<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** R15 : réservation sûre. Vérification de disponibilité et insertion dans la même transaction. */
final class Reservation
{
    /**
     * @param array<string,mixed> $demande
     * @return array{ok:bool,erreurs:string[],message:string,id:?int}
     */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        if (trim((string) $demande['nom_client']) === '' || trim((string) $demande['email']) === '') {
            return self::refus(['Le nom du client et le courriel sont obligatoires pour réserver.']);
        }

        // BEGIN IMMEDIATE (et non beginTransaction(), qui émet un BEGIN simple) : le verrou d'écriture
        // est pris AVANT la vérification, donc deux clients simultanés ne peuvent pas se croiser.
        $db->exec('BEGIN IMMEDIATE');
        $termine = false;
        try {
            $devis = Devis::evaluer($db, $demande, $jour);
            if (!$devis['reservable']) {
                return self::refus($devis['erreurs']); // ROLLBACK dans finally
            }
            $f = $devis['facture'];

            $st = $db->prepare(
                "INSERT INTO reservation
                   (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)"
            );
            $st->execute([
                (int) $demande['id_bungalow'],
                trim((string) $demande['nom_client']),
                trim((string) $demande['email']),
                (string) $demande['arrivee'],
                (string) $demande['depart'],
                (int) $demande['adultes'],
                (int) $demande['enfants'],
                $f['net'],
                $f['taxe'],
                $f['acompte'], // l'acompte est considéré comme versé
                $jour,
            ]);
            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $termine = true;

            return [
                'ok' => true,
                'erreurs' => [],
                'message' => "Réservation n° $id enregistrée. Acompte versé : " . number_format($f['acompte'], 0, ',', ' ') . ' Ar.',
                'id' => $id,
            ];
        } finally {
            // Dans tous les cas (refus ou exception) la transaction est fermée.
            if (!$termine) {
                try {
                    $db->exec('ROLLBACK');
                } catch (\Throwable) {
                    // aucune transaction ouverte : rien à annuler
                }
            }
        }
    }

    /** @param string[] $erreurs */
    private static function refus(array $erreurs): array
    {
        return ['ok' => false, 'erreurs' => $erreurs, 'message' => implode(' ', $erreurs), 'id' => null];
    }
}
