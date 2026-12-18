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

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return self::refus('La date du jour est invalide (format AAAA-MM-JJ).');
        }

        $db->exec('BEGIN IMMEDIATE');
        $termine = false;
        try {
            $st = $db->prepare('SELECT * FROM reservation WHERE id = ?');
            $st->execute([$id]);
            $r = $st->fetch();
            if (!$r) {
                return self::refus('Réservation inconnue.');
            }
            if ($r['statut'] === 'ANNULEE') {
                return self::refus('Cette réservation est déjà annulée.');
            }
            if ($jour >= $r['depart']) {
                return self::refus("Annulation impossible : la date d'annulation est égale ou postérieure au départ (séjour terminé).");
            }

            $jours = Dates::ecartJours($jour, $r['arrivee']); // négatif si l'arrivée est dépassée
            // R14 : seule la nuit d'arrivée décide de la saison.
            $pourcentage = self::pourcentage($jours, Saison::estHaute($r['arrivee']));
            $net = (int) $r['net'];
            $verse = (int) $r['verse'];
            $penalite = intdiv($net * $pourcentage + 50, 100);
            $remboursement = max(0, $verse - $penalite);
            $resteDu = max(0, $penalite - $verse);

        } finally {
            if (!$termine) {
                try {
                    $db->exec('ROLLBACK');
                } catch (\Throwable) {
                }
            }
        }
    }

    private static function refus(string $texte): array
    {
        return ['ok' => false, 'erreurs' => [$texte], 'message' => $texte, 'penalite' => 0, 'remboursement' => 0, 'resteDu' => 0];
    }
}
