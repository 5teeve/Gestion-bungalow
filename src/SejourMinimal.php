<?php
declare(strict_types=1);
namespace Bungalows;

final class SejourMinimal
{
    public static function sejourMinimal(array $nuits): int
    {
        $min = 1;
        foreach ($nuits as $nuit) {
            if (Saisons::estFinAnnee($nuit)) {
                return 5; // la plus forte exigence
            }
            if (Saisons::estHaute($nuit)) {
                $min = 3;
            }
        }
        return $min;
    }
}