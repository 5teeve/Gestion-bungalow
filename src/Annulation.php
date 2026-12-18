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
            $pourcentage = self::pourcentage($jours, Saisons::estHaute($r['arrivee']));
            $net = (int) $r['net'];
            $verse = (int) $r['verse'];
            $penalite = intdiv($net * $pourcentage + 50, 100);
            $remboursement = max(0, $verse - $penalite);
            $resteDu = max(0, $penalite - $verse);

            // Suppression logique : la ligne reste, le statut change.
            $up = $db->prepare(
                "UPDATE reservation SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ? WHERE id = ?"
            );
            $up->execute([$penalite, $remboursement, $jour, $id]);
            $db->exec('COMMIT');
            $termine = true;

            $ar = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ar';
            return [
                'ok' => true,
                'erreurs' => [],
                'message' => "Réservation n° $id annulée ($jours jours avant l'arrivée, pénalité $pourcentage % = " . $ar($penalite)
                    . '). Remboursement : ' . $ar($remboursement) . '. Reste dû : ' . $ar($resteDu) . '.',
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'resteDu' => $resteDu,
            ];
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
