<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** R8, R9, R10 : remises de longue durée et de fidélité. */
final class Remises
{
    /** R8 : 10 % à partir de 7 nuits, 15 % à partir de 14 nuits. */
    public static function pourcentageDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        return $nuits >= 7 ? 10 : 0;
    }

    /**
     * R9 : séjours terminés du client = réservations CONFIRMEE dont le départ est à la date du jour ou avant.
     * Le courriel identifie le client (majuscules et espaces autour ignorés).
     */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $st = $db->prepare(
            "SELECT COUNT(*) FROM reservation
              WHERE LOWER(TRIM(email)) = ? AND statut = 'CONFIRMEE' AND depart <= ?"
        );
        $st->execute([strtolower(trim($email)), $jour]);
        return (int) $st->fetchColumn();
    }

    /** R9 : 5 % à partir de 2 séjours, 8 % à partir de 5. Non applicable (0) si une nuit est de haute saison. */
    public static function pourcentageFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        return $sejoursTermines >= 2 ? 5 : 0;
    }

    /**
     * R10 : les remises ne se cumulent pas, la plus forte gagne ; à égalité, la longue durée.
     *
     * @return array{0:string,1:int} [type, pourcentage]
     */
    public static function choisir(int $duree, int $fidelite): array
    {
        if ($duree === 0 && $fidelite === 0) {
            return ['aucune', 0];
        }
        return $duree >= $fidelite ? ['longue durée', $duree] : ['fidélité', $fidelite];
    }

    /** Remise en ariary, arrondie à l'ariary le plus proche (0,5 vers le haut). */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
