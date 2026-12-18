<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    public static function prixNuit(int $base, string $nuit): int
    {
        $saison = Saisons::coefficient($nuit);
        $weekEnd = Saisons::estWeekEnd($nuit) ? 120 : 100;
        return intdiv($base * $saison * $weekEnd + 5000, 10000);
    }

    public static function pourcent(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }

    /** Montant lisible : « 1 198 800 Ar ». */
    public static function ar(int $n): string
    {
        return number_format($n, 0, ',', ' ') . ' Ar';
    }
}
