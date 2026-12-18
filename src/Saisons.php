<?php
declare(strict_types=1);

namespace Bungalows;

final class Saisons
{
    public const HAUTE = 150;
    public const MOYENNE = 120;
    public const BASSE = 100;

    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }
        return self::BASSE;
    }

    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === self::HAUTE;
    }

    public static function estFinAnnee(string $nuit): bool
    {
        $md = substr($nuit, 5);
        return $md >= '12-24' || $md <= '01-01';
    }

    public static function estWeekEnd(string $nuit): bool
    {
        $jour = Dates::lire($nuit)->format('N'); // 1 = lundi ... 7 = dimanche
        return $jour === '5' || $jour === '6';
    }
}
