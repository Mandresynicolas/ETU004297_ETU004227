<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class DemandeValidation
{
    /**
     *
     * @return array<int, string>
     */
    public static function valider(array $demande, string $jour, PDO $db): array
    {
        $erreurs = self::validerDates($demande, $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        $select = $db->prepare('SELECT id, nom, capacite FROM bungalow WHERE id = :id');
        $select->execute(['id' => (int) ($demande['id_bungalow'] ?? 0)]);
        $bungalow = $select->fetch();

        if ($bungalow === false) {
            return ['Le numéro de bungalow est inexistant.'];
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        $placesOccupees = $adultes + intdiv($enfants + 1, 2);

        if ($placesOccupees > (int) $bungalow['capacite']) {
            $erreurs[] = 'La capacité du bungalow ' . $bungalow['nom'] . ' est dépassée.';
        }

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }

        $nombreNuits = Dates::ecartJours(
            (string) $demande['arrivee'],
            (string) $demande['depart']
        );
        if ($nombreNuits > 30) {
            $erreurs[] = 'Un séjour dure 30 nuits au plus.';
        }

        return $erreurs;
    }

    /**
     * @return array<int, string>
     */
    public static function validerDates(array $demande, string $jour): array
    {
        $arrivee = Dates::lire((string) ($demande['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($demande['depart'] ?? ''));

        if ($arrivee === null || $depart === null) {
            return ['Les dates d\'arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $jourValide = Dates::lire($jour);
        if ($jourValide === null) {
            return ['La date du jour doit être une vraie date au format AAAA-MM-JJ.'];
        }

        $erreurs = [];
        if ((string) $demande['arrivee'] < $jour) {
            $erreurs[] = 'La date d\'arrivée ne peut pas être dans le passé.';
        }
        if ((string) $demande['depart'] <= (string) $demande['arrivee']) {
            $erreurs[] = 'Le départ doit être strictement après l\'arrivée.';
        }

        return $erreurs;
    }

    public static function placesOccupees(int $adultes, int $enfants): int
    {
        return $adultes + intdiv($enfants + 1, 2);
    }
}
