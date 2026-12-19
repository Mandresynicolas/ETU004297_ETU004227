<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class ReservationSure
{
    /**
     * Refait les contrôles, vérifie la disponibilité et insère dans une transaction BEGIN IMMEDIATE.
     *
     * @return array{ok:bool, erreurs:array<int,string>, id?:int, devis?:array}
     */
    public static function reserver(array $demande, string $jour, PDO $db): array
    {
        $erreurs = DemandeValidation::valider($demande, $jour, $db);

        if ($erreurs === []) {
            $nombreNuits = count(Dates::nuits($demande['arrivee'], $demande['depart']));
            $minimum = SejourSaison::minimumNuits($demande['arrivee'], $demande['depart']);
            if ($nombreNuits < $minimum) {
                $erreurs[] = 'Séjour trop court : ' . $minimum . ' nuits minimum pour cette période.';
            }
        }

        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs];
        }

        $transactionActive = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionActive = true;

            $conflit = Disponibilite::verifier(
                $db,
                (int) $demande['id_bungalow'],
                (string) $demande['arrivee'],
                (string) $demande['depart']
            );

            if ($conflit['count'] > 0) {
                if ($conflit['type'] === 'fermeture') {
                    $erreurs[] = 'Le bungalow est fermé pendant cette période.';
                } elseif ($conflit['nom'] !== null) {
                    $erreurs[] = 'Le bungalow est occupé (séjour de ' . $conflit['nom'] . ').';
                } else {
                    $erreurs[] = 'Le bungalow est occupé pour cette période.';
                }

                $db->exec('ROLLBACK');
                $transactionActive = false;
                return ['ok' => false, 'erreurs' => $erreurs];
            }

            $devis = RemiseTaxeAcompte::devis($demande, $jour, $db);

            $insert = $db->prepare(
                'INSERT INTO reservation
                 (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                 VALUES
                 (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, \'CONFIRMEE\', :net, :taxe, :verse, :cree_le)'
            );
            $insert->execute([
                'id_bungalow' => (int) $demande['id_bungalow'],
                'nom_client' => (string) $demande['nom_client'],
                'email' => (string) $demande['email'],
                'arrivee' => (string) $demande['arrivee'],
                'depart' => (string) $demande['depart'],
                'adultes' => (int) $demande['adultes'],
                'enfants' => (int) $demande['enfants'],
                'net' => (int) $devis['net'],
                'taxe' => (int) $devis['taxe'],
                'verse' => (int) $devis['acompte'],
                'cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionActive = false;

            return ['ok' => true, 'erreurs' => [], 'id' => $id, 'devis' => $devis];
        } catch (Throwable $exception) {
            if ($transactionActive) {
                try {
                    $db->exec('ROLLBACK');
                } catch (Throwable) {
                    // Aucun ROLLBACK supplémentaire si SQLite a déjà terminé la transaction.
                }
            }

            return ['ok' => false, 'erreurs' => ['Erreur pendant la réservation : ' . $exception->getMessage()]];
        }
    }
}
