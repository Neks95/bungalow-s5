# Journal de bord individuel

**Nom et prénom :** RAHAINGOSON Ambina Tiky Hasimbola
**Numéro étudiant :** ETU004069
**Binôme avec :** RAKOTOMANGA Nekena (ETU004092)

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
| 1 | 18/12/2026 11:46| 1 |Validation des dates (R1) | fb35963 | Ylang du 10 au 10 decembre: refus + erreur:Le depart doit etre strictement apres l'arrivee.| |
| 2 | 18/12/2026 12:01| 1 | Validation de la capacite du bungalow + controle du nombre adulte(R3)| d3c07aa | Ylang avec 0 adulte: refus + erreur: Il faut au moins un adulte.| |
| 3 | 18/12/2026 12:10| 1 | Limitation de la duree du sejour a 30 nuits(R4) | e1d401c | Ylang du 12 decembre 2026 au 18 janvier 2027: refus+erreur: Le sejour ne peut pas depasser 30 nuits. | |
|4 |18/12/2026  13:30 | 2 | Information des coefficients de saison(R5)| 8a9e5a6 | |
|5 | 18/12/2026 13:47 | 2 | calcul du tarif nuite avec les coefficients de saison et la majoration week-end(R6)| ea80830 | | | 
| 6 |18/12/2026 14:05 | 2 | informer la duree minimale du sejour selon le cas et caluculer le prix de chaque nuit dans un sejour| 82bd8de | | |
| 7 |18/12/2026 15:23 | 3 | calcul du prix de penalite selon le jour d'annulation et la periode| 18c7b84 | | |
| 8 |18/12/2026 15:43 | 3 | ajout de la methode qui applique les annulations| ef18bb84 | | |
|9|18/12 16h34 | bonus | creation du trigger + insert| | |



## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|fb35963
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | d104429 |
| 3 | `niveau-3` | |
