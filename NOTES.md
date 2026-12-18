# Notes du binôme

**Binôme :** Steven RASOLOFONIRINA (A) et Mihaja RASOLOFOHARIMALALA (B)
**Groupe / classe :** A / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1      | Validation de la demande (R1, R3, R4), route POST /devis. Branche niveau1-validation | Disponibilité (R2), requête SQL de chevauchement. Branche niveau1-disponibilite |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12). Branche niveau2-remises-taxe-acompte |
| 3 | Annulation (R13, R14), route `POST /annuler/@id`. Branche niveau3-annulation | Réservation sûre (R9, R15), route `POST /reserver`, `concurrence.php`. Branche niveau3-reservation-sure |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- Validation.php: implementation des R1, R3, R4 : dates valides, arrivée pas dans le passé, durée, adulte, capacité. Renvoie la liste des refus
- Devis.php: Utilisation de validation, disponibilité, séjour minimal et calcul. Renvoie le tableau resultat affiché par la page
- Disponibilites.php: Une seul requete sql utilise avec parametre lie, reservation, fermerture: meme bornes, ajout d'une option ignorer reservation
- Remises.php: R8 a R12 : remise, nombre de sejour termine d'un client, non-cumulable, taxe et acompte
- (modif) Devis.php: Brancher avec 'Devis::evaluer'
- Reservation.php: ajout d'une methode reserver 
- Saison.php: implementation de R5 : coefficient 100, 120 ou 150 d'une nuit, test de haute saison
- Tarif.php: implementation de R6 : prix d'une nuit (saison et week-end, en entiers) et détail nuit par nuit
- SejourMinimal.php: implementation de R7 : nombre minimal de nuits exigé (1, 3 ou 5) selon les nuits du séjour
- Annulation.php: implementation de R13, R14 : refus d'annulation, pénalité, remboursement, reste dû, suppression logique

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour d'un départ (Ylang 16 → 18 janvier 2027, après le séjour du 14 au 16) | Pas de chevauchement : comparaisons strictes `<` et `>`, le jour du départ n'est pas une nuit | Jeu d'essai du niveau 1 sur la page : accepté. Ylang 14 → 16 refusé (occupé) |
| 2 | R2 | Départ le jour du début de fermeture, arrivée le jour de la réouverture (Vanille 27 février → 1er mars et 8 → 10 mars 2027) | Les fermetures ont les mêmes bornes que les réservations : acceptés. 2 → 4 mars refusé | Trois essais sur la page, date du jour `2026-12-18` |
| 3 | R1 | Date inexistante ou mal écrite (`2027-02-30`, `2027-2-5`) | Lecture stricte avec `Dates::lire` ; si une date est invalide, **seul** ce refus s'affiche | Champ de date transformé en champ texte dans le navigateur (F12) : un seul refus affiché |
| 4 | R3 | Deux enfants occupent une place, arrondi supérieur (Vanille 2 adultes / 5 enfants) | Places = `adultes + intdiv(enfants + 1, 2)` : 2 + 3 = 5 pour 4 places, refus. 2 / 4 donne 4 places, accepté | Essais Vanille 2 / 4 et 2 / 5 |
| 5 | R5, R7 | Haute saison qui enjambe le 1er janvier ; période du 24 décembre au 1er janvier | Test avec `ou` (`MM-JJ >= 12-15` ou `MM-JJ <= 01-05`) et non `et` ; séjour minimal testé sur **toutes** les nuits | 24 → 27 décembre 2027 refusé (5 nuits) ; 20 → 23 décembre accepté ; exemple H (28 décembre → 3 janvier : 1 728 000) |

## Table de décision de l'annulation

| Jours avant l'arrivée              | Hors haute saison | Haute saison |
| ---------------------------------- | ----------------- | ------------ |
| 14 ou plus (28 ou plus)            | 0%                | 0%           |
| 7 à 13 (14 à 27)                   | 30%               | 30%          |
| 2 à 6 (4 à 13)                     | 70%               | 70%          |
| 0 ou 1 (0 à 3), ou arrivée dépassé | 100%              | 100%         |

## Réponses aux questions

Reponse niveau 1(tableau a remplir):
Période 1 | Période 2 | Chevauchement ?
10 → 14 janvier | 14 → 16 janvier | Non
10 → 14 janvier | 13 → 15 janvier | Oui
10 → 20 janvier | 12 → 13 janvier | Oui
10 → 12 janvier | 10 → 12 janvier | Oui

1. Question 1: Deux périodes se chevauchent si `début1 < fin2 ET fin1 > début2`. Avec `<=` le départ et l'arrivée du même jour seraient refusés (cas 1).

2. Le client qui part libère le bungalow le matin et le suivant arrive l'après-midi : une nuit seulement les sépare, il n'y a aucune nuit en commun. Refuser cette arrivée laisserait un bungalow vide et ferait perdre une réservation à l'hôtel. Dans un hotels ordinaire des qu'un client libere une chambre le suivant peut directement rentrer apres le rangement.

3. **14 juillet contre 15 juillet, annulation à 13 jours.** Le 14 juillet est dans une saison moyenne : d'apres le tableau de decision precedent, « 7 à 13 jours » est dans le 30 %. Le 15 juillet est de haute saison : les seuils sont doublés (R14) et 13 jours tombent dans « 4 à 13 jours », donc 70 %.

4. **Pourquoi pas de `DELETE`.** Parce qu'elle perdra l'historique d'annulation. Informations perdus: la pénalité et la trace du séjour annulé.

5. **Double réservation.** Séquence d'une double reservation : - (1) le client 1 vérifie la disponibilite : libre - (2) le client 2 verifie la disponibilite : libre aussi - (3) le client 1 insère sa reservation - (4) le client 2 insère aussi sa reservation : deux reservations en meme temps.
   `BEGIN IMMEDIATE` demande le verrou d'ecriture **dès le debut** de la transaction, avant la verification. Le client 2 ne peut pas commencer sa verification tant que le client 1 n'a pas fait `COMMIT` ; à ce moment il voit le bungalow occupe et refuse. Verification et insertion forment donc un seul bloc indivisible. Preuve dans `concurrence.php`.

6. La deifference entre « non cumulable » et « non applicable » c'est que pour « non cumulable » la remise de fidelite exite mais elle ne peut pas etre additionnee a la remise de longue duree, une seul gagne mais pour « non applicable » il n'y a aucune remise de fidelite en haute saison

7. Parce que la taxe n'est comptee que sur les 7 premières nuits (R11)

8. Séquence : A vérifie, le bungalow est libre ; B vérifie, le bungalow est libre ; A insère ; B insère : deux réservations confirmées sur les mêmes nuits. `BEGIN IMMEDIATE` prend le verrou d'écriture avant la vérification : B ne peut pas commencer sa vérification (ou échoue tout de suite) tant que A n'a pas fait `COMMIT` ; après quoi B voit la réservation de A et la refuse.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

- **Symptôme :** deux clients réservent le même bungalow aux mêmes dates ; `concurrence.php` (a) affiche 2 réservations.
- **Cause :** vérification puis insertion sans verrou ; avec `beginTransaction()`, le verrou n'est pris qu'à la première écriture.
- **Correction :** `BEGIN IMMEDIATE` avant la vérification, `COMMIT` ou `ROLLBACK` dans tous les cas.
- **Preuve :** `concurrence.php` (b) : le second client est bloqué puis refusé (bungalow occupé).
