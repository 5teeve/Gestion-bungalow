# Notes du binôme

**Binôme :** Steven RASOLOFONIRINA (A) et Mihaja RASOLOFOHARIMALALA (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4), route POST /devis. Branche niveau1-validation | Disponibilité (R2), requête SQL de chevauchement |
| 2 | | R8 à R12 :remises, non-cumulable, fidélité (SQL sur courriel), taxe sur 7 nuits, acompte, Questions 3 et 4 |
| 3 | | R15 : `BEGIN IMMEDIATE` avec `COMMIT` ou `ROLLBACK` dans tous les cas, route `POST /reserver`, `concurrence.php |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
- Validation.php: implementation des R1, R3, R4 : dates valides, arrivée pas dans le passé, durée, adulte, capacité. Renvoie la liste des refus
- Devis.php: Utilisation de validation, disponibilité, séjour minimal et calcul. Renvoie le tableau resultat affiché par la page
- Disponibilites.php: Une seul requete sql utilise avec parametre lie, reservation, fermerture: meme bornes, ajout d'une option ignorer reservation
- Remises.php: R8 a R12 : remise, nombre de sejour termine d'un client, non-cumulable, taxe et acompte
- (modif) Devis.php: Brancher avec 'Devis::evaluer'
- Reservation.php: ajout d'une methode reserver 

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

5. **14 juillet contre 15 juillet, annulation à 13 jours.** Le 14 juillet est dans une saison moyenne : d'apres le tableau de decision precedent,  « 7 à 13 jours » est dans le 30 %. Le 15 juillet est de haute saison : les seuils sont doublés (R14) et 13 jours tombent dans « 4 à 13 jours », donc 70 %.

6. **Pourquoi pas de `DELETE`.** Parce qu'elle perdra l'historique d'annulation. Informations perdus: la pénalité et la trace du séjour annulé.

7. **Double réservation.** Séquence d'une double reservation : 
    - (1) le client 1 vérifie la disponibilite : libre 
    - (2) le client 2 verifie la disponibilite : libre aussi
    - (3) le client 1 insère sa reservation 
    - (4) le client 2 insère aussi sa reservation : deux reservations en meme temps. 
`BEGIN IMMEDIATE` demande le verrou d'ecriture **dès le debut** de la transaction, avant la verification. Le client 2 ne peut pas commencer sa verification tant que le client 1 n'a pas fait `COMMIT` ; à ce moment il voit le bungalow occupe et refuse. Verification et insertion forment donc un seul bloc indivisible. Preuve dans `concurrence.php`.

3. La deifference entre « non cumulable » et « non applicable » c'est que pour « non cumulable » la remise de fidelite exite mais elle ne peut pas etre additionnee a la remise de longue duree, une seul gagne mais pour « non applicable » il n'y a aucune remise de fidelite en haute saison

4. Parce que la taxe n'est comptee que sur les 7 premières nuits (R11)

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
