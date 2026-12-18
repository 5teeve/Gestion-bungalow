# Notes du binôme

**Binôme :** Steven RASOLOFONIRINA (A) et Mihaja RASOLOFOHARIMALALA (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4), route POST /devis. Branche niveau1-validation | Disponibilité (R2), requête SQL de chevauchement. Branche niveau1-disponibilite |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
- Validation.php: implementation des R1, R3, R4 : dates valides, arrivée pas dans le passé, durée, adulte, capacité. Renvoie la liste des refus
- Devis.php: Utilisation de validation, disponibilité, séjour minimal et calcul. Renvoie le tableau resultat affiché par la page

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus) | 0% | 0% |
| 7 à 13 (14 à 27) | 30% | 30% |
| 2 à 6 (4 à 13) | 70% | 70% |
| 0 ou 1 (0 à 3), ou arrivée dépassé | 100% | 100% |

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
