<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{

    public static function controler(array $d, ?array $bungalow, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['La date du jour n\'est pas une vraie date au format AAAA-MM-JJ.'];
        }

        $datesInvalides = [];
        if (Dates::lire($d['arrivee']) === null) {
            $datesInvalides[] = 'La date d\'arrivée n\'est pas une vraie date au format AAAA-MM-JJ.';
        }
        if (Dates::lire($d['depart']) === null) {
            $datesInvalides[] = 'La date de départ n\'est pas une vraie date au format AAAA-MM-JJ.';
        }
        if ($datesInvalides) {
            return $datesInvalides;
        }

        $erreurs = [];
        if ($bungalow === null) {
            $erreurs[] = 'Ce bungalow n\'existe pas.';
        }
        if ($d['arrivee'] < $jour) {
            $erreurs[] = 'L\'arrivée ne peut pas être dans le passé.';
        }
        if ($d['depart'] <= $d['arrivee']) {
            $erreurs[] = 'Le départ doit être strictement après l\'arrivée.';
        } elseif (Dates::ecartJours($d['arrivee'], $d['depart']) > 30) {
            $erreurs[] = 'Un séjour dure 30 nuits au plus.'; // R4
        }
        if ($d['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.'; // R4
        }
        if ($d['enfants'] < 0) {
            $erreurs[] = 'Le nombre d\'enfants ne peut pas être négatif.';
        }
        if ($bungalow !== null && $d['adultes'] >= 0 && $d['enfants'] >= 0) {
            $places = $d['adultes'] + intdiv($d['enfants'] + 1, 2); // R3 : enfants/2 arrondi au supérieur
            if ($places > (int) $bungalow['capacite']) {
                $erreurs[] = sprintf(
                    'Capacité dépassée : %d place(s) nécessaire(s) pour %d dans le bungalow %s.',
                    $places,
                    (int) $bungalow['capacite'],
                    $bungalow['nom']
                );
            }
        }
        return $erreurs;
    }
}
