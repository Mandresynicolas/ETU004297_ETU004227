<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentagePenalite(string $dateAnnulation, string $arrivee): int
    {
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaison = SejourSaison::coefficientPourDate($arrivee) === 150;
        $seuilZero = $hauteSaison ? 28 : 14;
        $seuilTrente = $hauteSaison ? 14 : 7;
        $seuilSoixanteDix = $hauteSaison ? 4 : 2;

        if ($joursAvant >= $seuilZero) {
            return 0;
        }
        if ($joursAvant >= $seuilTrente) {
            return 30;
        }
        if ($joursAvant >= $seuilSoixanteDix) {
            return 70;
        }
        return 100;
    }

    public static function calculer(string $dateAnnulation, string $arrivee, int $net, int $verse): array
    {
        $pourcentage = self::pourcentagePenalite($dateAnnulation, $arrivee);
        $penalite = intdiv($net * $pourcentage + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }

    public static function annuler(PDO $db, int $id, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['erreur' => 'La date d\'annulation doit être une vraie date au format AAAA-MM-JJ.'];
        }

        $select = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $select->execute(['id' => $id]);
        $reservation = $select->fetch();

        if ($reservation === false) {
            return ['erreur' => 'Réservation inconnue.'];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['erreur' => 'Cette réservation est déjà annulée.'];
        }
        if ($dateAnnulation >= (string) $reservation['depart']) {
            return ['erreur' => 'La date d\'annulation est égale ou postérieure au départ : le séjour est terminé.'];
        }

        $calcul = self::calculer(
            $dateAnnulation,
            (string) $reservation['arrivee'],
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        $update = $db->prepare(
            'UPDATE reservation
             SET statut = :statut,
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annulee_le
             WHERE id = :id'
        );
        $update->execute([
            'statut' => 'ANNULEE',
            'penalite' => $calcul['penalite'],
            'remboursement' => $calcul['remboursement'],
            'annulee_le' => $dateAnnulation,
            'id' => $id,
        ]);

        return ['calcul' => $calcul];
    }
}
