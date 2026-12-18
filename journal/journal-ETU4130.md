# Journal de bord individuel

**Nom et prénom :** RASOLOFONIRINA Eric Steven
**Numéro étudiant :** ETU4130
**Binôme avec :** RASOLOFOMAROMALALA Mihaja (ETU4167)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 12h02 | 1 | Ajout des validations (R1, R3, R4) | `40eb96a` | Bungalow: Ylang, Sejour: 10 → 13 février
2027, Adults/enfants: 2/1; Bungalow: Vanille, Sejour: 10 → 13 février
2027, Adults/enfants: 2/4; | Aucune |
| 1 | 18/12 13h15 | 1 | Fusion des validation avec la disponibilite (R1, R2, R3, R4) | 586abc3 | Bungalow: Ylang, Sejour: 10 → 13 février
2027, Adults/enfants: 2/1; Bungalow: Vanille, Sejour: 10 → 13 février
2027, Adults/enfants: 2/4; Bungalow: Vanille, Sejour: 30 fevier → 04 Mars
2027, Adults/enfants: 2/ | Tous les resultats attendu sont correctes |
| 2 | 18/12 14h35 | 2 | Prix specifique des saisons | 9895a6b | Bungalow: Ylang, Sejour: 04 → 07 février
2027, Adults/enfants: 2/0; | Aucune resultat ne s'affiche, correction en cours |
| 3 | 18/12 15h20 | 3 | Annulation | 223d334 | Bungalow: Ylang, Nom: Rakoto, Sejour: 10 → 14 janvier 
2027, Adults/enfants: 2/0; Date du jour: 27/12/2026; Bungalow: Ylang, Nom: Rakoto, Sejour: 10 → 14 janvier 
2027, Adults/enfants: 2/0; Date du jour: 03/01/2027; | Aucune |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | fb6747d | Calculer devis n'affiche aucune resultat et n'apporte aucune modification | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 586abc3 |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | fccd398 |
