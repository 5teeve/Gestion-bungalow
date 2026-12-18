<?php
declare(strict_types=1);

namespace Bungalows;
use PDO;
final class Devis
{
    public static function evaluer(PDO $db, array $demande, string $jour): array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $st->execute([(int) $demande['id_bungalow']]);
        $bungalow = $st->fetch() ?: null;

        // 1. Demande valide ? (R1, R3, R4). Sinon, on s'arrête : R2 et R7 ne sont contrôlés que si la demande est valide.
        $erreurs = Validation::controler($demande, $bungalow, $jour);
        if ($erreurs !== []) {
            return self::refus($erreurs);
        }

        $arrivee = (string) $demande['arrivee'];
        $depart = (string) $demande['depart'];
        $nuits = Dates::nuits($arrivee, $depart);

        // 2. Disponibilité (R2) et séjour minimal (R7) : les deux refus peuvent s'afficher ensemble.
        if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $arrivee, $depart)) {
            $erreurs[] = 'Bungalow occupé sur tout ou partie de ces dates (réservation ou fermeture).';
        }
        $minimum = SejourMinimal::sejourMinimal($nuits);
        if (count($nuits) < $minimum) {
            $erreurs[] = "Séjour minimal : $minimum nuits pour ces dates.";
        }
        if ($erreurs !== []) {
            return self::refus($erreurs);
        }

        // R5, R6 : détail des prix nuit par nuit.
        $base = (int) $bungalow['prix_base'];
        $detail = [];
        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            $detail[] = [$nuit, Tarif::prixNuit($base, $nuit)];
            $hauteSaison = $hauteSaison || Saisons::estHaute($nuit);
        }

        // R8 à R12 : remise, taxe, total et acompte.
        $sejoursTermines = Remises::sejoursTermines($db, (string) $demande['email'], $jour);
        $facture = Facture::calculer(
            $detail,
            (int) $demande['adultes'],
            $sejoursTermines,
            $hauteSaison,
            $arrivee,
            $jour
        );

        $libelleRemise = $facture['pourcentage'] > 0
            ? 'Remise ' . $facture['typeRemise'] . ' ' . $facture['pourcentage'] . ' %'
            : 'Aucune remise';

        return [
            'erreurs' => [],
            'bungalow' => $bungalow,
            'lignes' => [
                ['Nombre de nuits', (string) $facture['nuits']],
                ['Sous-total', $facture['sousTotal']],
                [$libelleRemise, $facture['remise']],
                ['Net', $facture['net']],
                ['Taxe de séjour', $facture['taxe']],
                ['Total', $facture['total']],
                ['Acompte', $facture['acompte']],
            ],
            'detail' => $detail,
            'reservable' => true,
            'facture' => $facture,
        ];
    }

    /** @param string[] $erreurs */
    private static function refus(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false, 'facture' => null];
    }
}
