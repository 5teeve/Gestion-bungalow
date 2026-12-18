<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Disponibilité d'un bungalow (R2). */
final class Disponibilite
{
    /**
     * Compte les conflits avec une seule requête.
     * Deux périodes [a, d[ se chevauchent si elles ont une nuit en commun :
     *     debut1 < fin2  ET  fin1 > debut2   (les bornes égales ne se chevauchent pas).
     *
     * @param int|null $ignorer numéro d'une réservation à ne pas compter (modification d'un séjour)
     * @return array{reservations:int, fermetures:int}
     */
    public static function conflits(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): array
    {
        $sql = "SELECT
            (SELECT COUNT(*) FROM reservation
              WHERE id_bungalow = :b1 AND statut = 'CONFIRMEE'
                AND arrivee < :d1 AND depart > :a1
                AND (:i1 IS NULL OR id <> :i2)) AS reservations,
            (SELECT COUNT(*) FROM fermeture
              WHERE id_bungalow = :b2 AND debut < :d2 AND fin > :a2) AS fermetures";
        $st = $db->prepare($sql);
        $st->execute([
            ':b1' => $idBungalow, ':d1' => $depart, ':a1' => $arrivee, ':i1' => $ignorer, ':i2' => $ignorer,
            ':b2' => $idBungalow, ':d2' => $depart, ':a2' => $arrivee,
        ]);
        $ligne = $st->fetch();
        return ['reservations' => (int) $ligne['reservations'], 'fermetures' => (int) $ligne['fermetures']];
    }

    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): bool
    {
        $c = self::conflits($db, $idBungalow, $arrivee, $depart, $ignorer);
        return $c['reservations'] === 0 && $c['fermetures'] === 0;
    }

    /** Refus à afficher (vide si libre). */
    public static function refus(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): array
    {
        $c = self::conflits($db, $idBungalow, $arrivee, $depart, $ignorer);
        $erreurs = [];
        if ($c['reservations'] > 0) {
            $erreurs[] = 'Bungalow occupé : une réservation confirmée a au moins une nuit en commun avec ce séjour.';
        }
        if ($c['fermetures'] > 0) {
            $erreurs[] = 'Bungalow fermé : une période de fermeture a au moins une nuit en commun avec ce séjour.';
        }
        return $erreurs;
    }
}
