<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class RemiseTaxeAcompte
{
    public static function devis(array $demande, string $jour, PDO $db): array
    {
        $arrivee = (string) $demande['arrivee'];
        $depart = (string) $demande['depart'];
        $adultes = (int) $demande['adultes'];
        $nuits = Dates::nuits($arrivee, $depart);

        $select = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $select->execute(['id' => (int) $demande['id_bungalow']]);
        $bungalow = $select->fetch();
        $base = (int) $bungalow['prix_base'];

        $detail = [];
        $sousTotal = 0;
        $aUneNuitDeHauteSaison = false;

        foreach ($nuits as $nuit) {
            $coefficientSaison = SejourSaison::coefficientPourDate($nuit);
            if ($coefficientSaison === 150) {
                $aUneNuitDeHauteSaison = true;
            }

            $jourSemaine = (int) Dates::lire($nuit)->format('N');
            $coefficientWeekend = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;
            $prix = intdiv($base * $coefficientSaison * $coefficientWeekend + 5000, 10000);

            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }

        $remiseType = 'aucune';
        $pourcentageRemise = 0;

        $nombreNuits = count($nuits);
        $pourcentageLongueDuree = 0;
        if ($nombreNuits >= 14) {
            $pourcentageLongueDuree = 15;
        } elseif ($nombreNuits >= 7) {
            $pourcentageLongueDuree = 10;
        }

        $pourcentageFidelite = 0;
        if (!$aUneNuitDeHauteSaison) {
            $nombreSejours = self::compterSejoursTermines((string) $demande['email'], $jour, $db);
            if ($nombreSejours >= 5) {
                $pourcentageFidelite = 8;
            } elseif ($nombreSejours >= 2) {
                $pourcentageFidelite = 5;
            }
        }

        if ($pourcentageLongueDuree > $pourcentageFidelite) {
            $remiseType = 'longue durée';
            $pourcentageRemise = $pourcentageLongueDuree;
        } elseif ($pourcentageFidelite > $pourcentageLongueDuree) {
            $remiseType = 'fidélité';
            $pourcentageRemise = $pourcentageFidelite;
        } elseif ($pourcentageLongueDuree !== 0) {
            $remiseType = 'longue durée';
            $pourcentageRemise = $pourcentageLongueDuree;
        }

        $remise = $pourcentageRemise === 0
            ? 0
            : intdiv($sousTotal * $pourcentageRemise + 50, 100);
        $net = $sousTotal - $remise;

        $taxe = 2000 * $adultes * min($nombreNuits, 7);
        $total = $net + $taxe;

        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($joursAvantArrivee < 7) {
            $acompte = $net;
        } else {
            $acompte = intdiv($net * 30 + 99999, 100000) * 1000;
            if ($acompte > $net) {
                $acompte = $net;
            }
        }

        return [
            'nombre_nuits' => $nombreNuits,
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'remise_type' => $remiseType,
            'remise_pourcentage' => $pourcentageRemise,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }

    public static function compterSejoursTermines(string $email, string $jour, PDO $db): int
    {
        $select = $db->prepare(
            'SELECT COUNT(*) AS nombre
             FROM reservation
             WHERE statut = \'CONFIRMEE\'
               AND depart <= :jour
               AND lower(trim(email)) = lower(trim(:email))'
        );
        $select->execute(['jour' => $jour, 'email' => $email]);

        return (int) $select->fetchColumn();
    }
}
