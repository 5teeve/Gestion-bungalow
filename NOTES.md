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
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
