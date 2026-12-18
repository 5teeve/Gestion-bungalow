<?php
declare(strict_types=1);

namespace Bungalows;

/** Montants d'un devis (R8 à R12), tous en ariary entiers. */
final class Facture
{
    /**
     * @param array<int,array{0:string,1:int}> $detail liste de [nuit, prix]
     * @return array{nuits:int,sousTotal:int,typeRemise:string,pourcentage:int,remise:int,net:int,taxe:int,total:int,acompte:int}
     */
    public static function calculer(array $detail, int $adultes, int $sejoursTermines, bool $hauteSaison, string $arrivee, string $jour): array
    {
        $nuits = count($detail);
        $sousTotal = 0;
        foreach ($detail as [$nuit, $prix]) {
            $sousTotal += $prix;
        }

        [$type, $pourcentage] = Remises::choisir(
            Remises::pourcentageDuree($nuits),
            Remises::pourcentageFidelite($sejoursTermines, $hauteSaison)
        );
        $remise = Remises::montant($sousTotal, $pourcentage);
        $net = $sousTotal - $remise;

        // R11 : 2 000 Ar par adulte et par nuit, sur les 7 premières nuits seulement. Jamais remisée.
        $taxe = 2000 * $adultes * min(7, $nuits);

        // R12 : acompte = 30 % du net arrondi au millier supérieur, sans dépasser le net ;
        // le net entier si l'arrivée est dans moins de 7 jours.
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            $acompte = $net;
        } else {
            $acompte = min($net, intdiv($net * 30 + 99999, 100000) * 1000);
        }

        return [
            'nuits' => $nuits,
            'sousTotal' => $sousTotal,
            'typeRemise' => $type,
            'pourcentage' => $pourcentage,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $acompte,
        ];
    }
}
