# Notes du binôme

**Binôme :** Steeve (A) et Mihaja (B)
**Groupe / classe :** A / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) : `Validation` | Disponibilité (R2) : `Disponibilite` |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

 Reponse niveau 1(tableau a remplir):
Période 1	    | Période 2	        | Chevauchement ?
10 → 14 janvier	| 14 → 16 janvier	| Non
10 → 14 janvier	| 13 → 15 janvier	| Oui
10 → 20 janvier	| 12 → 13 janvier	| Oui
10 → 12 janvier	| 10 → 12 janvier	| Oui

1. Question 1: Deux périodes se chevauchent si `début1 < fin2 ET fin1 > début2`. Avec `<=` le départ et l'arrivée du même jour seraient refusés (cas 1).

2. Le client qui part libère le bungalow le matin et le suivant arrive l'après-midi : une nuit seulement les sépare, il n'y a aucune nuit en commun. Refuser cette arrivée laisserait un bungalow vide et ferait perdre une réservation à l'hôtel. Dans un hotels ordinaire des qu'un client libere une chambre le suivant peut directement rentrer apres le rangement. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
