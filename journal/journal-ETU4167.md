# Journal de bord individuel

**Nom et prénom :** RASOLOFOMAROMALALA Mihaja Nasandratriniavo
**Numéro étudiant :** ETU4167
**Binôme avec :** RASOLOFONIRINA Eric Steeven (ETU4130)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h04 | 1 | Reponse tableau 4 cas | b001507 | | |
| 2 | 18/12 12h20 | 1 | Reponse question 1 | eb9d54c | | |
| 3 | 18/12 12h47 | 1 | Requete sql unique | b9d1e4b | PASS - refus"occupe" | les departs et arrives le meme jour ne se chevauche pas |
| 4 | 18/12 14h07 | 2 | Ajout de remise | e416329 | BVanille  |
| 5 | 18/12 14h41 | 2 | Ajout d'une facture | 702d8ec | Vanille, 10 → 13 février 2027, 2 adultes / 0 enfant | Le calcul utilise uniquement les trois nuits demandées |
| 6 | 18/12 15h10 | 3 | Ajout d'une reservation | 9e6c15b | Vanille, 1er → 4 avril 2027, 2 adultes, jour du 18 décembre 2026. Deux clients demandent simultanément les mêmes nuits - refus | Remarque : BEGIN IMMEDIATE bloque la seconde transaction dès le début, puis vérifie de nouveau la disponibilité : il empêche ainsi toute double réservation |
| 7 | 18/12 15h20 | 3 | Ajout d'une route POST /reserver | 8d9e82c | | 
| 8 | 18/12 15h28 | 3 | Ajout d'un petit script pour une concurrence | d633fcf |Avec le verrou une seule reservation est confirme en cas de demande simultanee | 
| 9 | 18/12 15h58 | 2 | Correction du calcul de devis | aa4e29f | Vanille, 10 → 13 février 2027, 2 adultes, jour 18 décembre 2026 : PASS — 3 nuits, sous-total 576 000 Ar, taxe 12 000 Ar, acompte 173 000 Ar\ | Remarque : Le devis est maintenant calculé dans Devis::evaluer après les contrôles de validité, de disponibilité et de séjour minimal |



## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | 40eb96a | code trop long | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | fb6747d |
| 3 | `niveau-3` | |
