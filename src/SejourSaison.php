<?php
declare(strict_types=1);

namespace Bungalows;

final class SejourSaison
{
    public static function coefficientPourDate(string $date): int
    {
        $moisJour = substr($date, 5, 5);

        if ($moisJour >= '12-15' || $moisJour <= '01-05') {
            return 150;
        }
        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 120;
        }
        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || ($moisJour >= '12-15' && $moisJour <= '12-31')) {
            return 150;
        }

        return 100;
    }

    public static function saisonPourDate(string $date): string
    {
        return match (self::coefficientPourDate($date)) {
            150 => 'haute',
            120 => 'moyenne',
            default => 'basse',
        };
    }

    public static function coefficientsParNuit(string $arrivee, string $depart): array
    {
        $coefficients = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $coefficients[$nuit] = self::coefficientPourDate($nuit);
        }
        return $coefficients;
    }

    public static function minimumNuits(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
        }

        foreach ($nuits as $nuit) {
            if (self::coefficientPourDate($nuit) === 150) {
                return 3;
            }
        }

        return 1;
    }

    public static function compterSaisons(string $arrivee, string $depart): array
    {
        $total = ['haute' => 0, 'moyenne' => 0, 'basse' => 0];
        foreach (self::coefficientsParNuit($arrivee, $depart) as $coefficient) {
            $saison = match ($coefficient) {
                150 => 'haute',
                120 => 'moyenne',
                default => 'basse',
            };
            $total[$saison]++;
        }
        return $total;
    }
}
