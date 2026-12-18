<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentage(int $jours, bool $hauteSaison): int
    {
        [$s0, $s1, $s2] = $hauteSaison ? [28, 14, 4] : [14, 7, 2];
        if ($jours >= $s0) {
            return 0;
        }
        if ($jours >= $s1) {
            return 30;
        }
        return $jours >= $s2 ? 70 : 100;
    }

    private static function refus(string $texte): array
    {
        return ['ok' => false, 'erreurs' => [$texte], 'message' => $texte, 'penalite' => 0, 'remboursement' => 0, 'resteDu' => 0];
    }
}
