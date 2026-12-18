<?php
declare(strict_types=1);

namespace Bungalows;
use PDO;
final class Devis
{
    public static function bungalow(PDO $db, int $id): ?array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public static function evaluer(PDO $db, array $d, string $jour): array
    {
        $bungalow = self::bungalow($db, $d['id_bungalow']);
        // Niveau 1 : validité (R1, R3, R4).
        $erreurs = Validation::controler($d, $bungalow, $jour);
        if ($erreurs) {
            return ['erreurs' => $erreurs, 'bungalow' => $bungalow];
        }

        // Demande valide : disponibilité (R2)
        $erreurs = array_merge($erreurs, Disponibilite::refus($db, $d['id_bungalow'], $d['arrivee'], $d['depart']));
        if ($erreurs) {
            return ['erreurs' => $erreurs, 'bungalow' => $bungalow];
        }
        return ['erreurs' => [], 'bungalow' => $bungalow];

    }
}

?>