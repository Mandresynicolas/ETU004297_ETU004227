<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Contrôle les chevauchements entre réservations confirmées et fermetures. */
final class Disponibilite
{
    /**
     * Compte les conflits avec une seule requête SQL.
     * ignoreReservation permet d'ignorer une réservation précise lors d'une modification.
     *
     * @return array{count:int, type:?string, nom:?string}
     */
    public static function verifier(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignoreReservation = null): array
    {
        $ignore = $ignoreReservation ?? 0;
        $sql = <<<'SQL'
            SELECT
                (SELECT COUNT(*)
                 FROM reservation r
                 WHERE r.id_bungalow = :id_reservation
                   AND r.statut = 'CONFIRMEE'
                   AND (:ignore = 0 OR r.id != :ignore_reservation)
                   AND r.arrivee < :depart_reservation
                   AND r.depart > :arrivee_reservation) AS nombre_reservations,
                (SELECT COUNT(*)
                 FROM fermeture f
                 WHERE f.id_bungalow = :id_fermeture
                   AND f.debut < :depart_fermeture
                   AND f.fin > :arrivee_fermeture) AS nombre_fermetures,
                (SELECT r.nom_client
                 FROM reservation r
                 WHERE r.id_bungalow = :id_nom_reservation
                   AND r.statut = 'CONFIRMEE'
                   AND (:ignore_nom = 0 OR r.id != :ignore_nom_reservation)
                   AND r.arrivee < :depart_nom_reservation
                   AND r.depart > :arrivee_nom_reservation
                 LIMIT 1) AS nom_reservation
SQL;

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'id_reservation' => $idBungalow,
            'ignore' => $ignore,
            'ignore_reservation' => $ignore,
            'depart_reservation' => $depart,
            'arrivee_reservation' => $arrivee,
            'id_fermeture' => $idBungalow,
            'depart_fermeture' => $depart,
            'arrivee_fermeture' => $arrivee,
            'id_nom_reservation' => $idBungalow,
            'ignore_nom' => $ignore,
            'ignore_nom_reservation' => $ignore,
            'depart_nom_reservation' => $depart,
            'arrivee_nom_reservation' => $arrivee,
        ]);

        $row = $stmt->fetch();
        $nombreReservations = (int) ($row['nombre_reservations'] ?? 0);
        $nombreFermetures = (int) ($row['nombre_fermetures'] ?? 0);
        $nombre = $nombreReservations + $nombreFermetures;
        $nom = $row['nom_reservation'] !== null ? (string) $row['nom_reservation'] : null;

        $type = $nom !== null
            ? 'reservation'
            : ($nombreFermetures > 0 ? 'fermeture' : null);

        return ['count' => $nombre, 'type' => $type, 'nom' => $nom];
    }

    public static function occupe(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignoreReservation = null): bool
    {
        return self::verifier($db, $idBungalow, $arrivee, $depart, $ignoreReservation)['count'] > 0;
    }
}
