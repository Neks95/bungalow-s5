# Notes du binôme

**Binôme :** RAHAINGOSON Ambina Tsiky Hasimbola  (A) et RAKOTOMANGA Nekena(B)
**Groupe / classe :P18 B**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |R1,R3,R4|R2|
| 2 | R5,R6,R7|R8 a R12 |
| 3 | R13,R14 | R15 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
->Classe Disponibilite pour gerer la disponibilite sur [arrive;depart[ , fermeture en une seule requete 

-Classe ValidationDemande pour gerer la validation des dates et de la capacite ainsi que le nombre d'individu dans la demande

-Classe Tarifs gere les coefficients de saison et les prix des nuites

-Classe Devis gere le calcul de devis avec taxe et remise compris et contient des methodes pour le calcul des remises, accompte et taxe

-Classe ServiceDevis gere le traitement du calcul de la devise avec verification de toutes les regles a appliquees 



## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (hors HS) / 28 ou plus (HS) | 0 % | 0 % |
| 7 à 13 (hors HS) / 14 à 27 (HS) | 30 % | 30 % |
| 2 à 6 (hors HS) / 4 à 13 (HS) | 70 % | 70 % |
| 0 ou 1 (hors HS) / 0 à 3 (HS), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

### Question 1 — Chevauchement de deux sejours

Condition unique : `A.arrivee < B.depart ET A.depart > B.arrivee` (deux comparaisons strictes).

Un sejour occupe les nuits de `arrivee` inclus a `depart` exclu : l'intervalle est `[arrivee, depart[`. Deux sejours se chevauchent si le debut de l'un est strictement avant la fin de l'autre et sa fin strictement apres le debut de l'autre. Sur une droite, deux intervalles `[arrivee, depart[` se coupent si et seulement si chacun commence avant que l'autre ne finisse.

| Periode 1 | Periode 2 | Chevauchement ? | Verification |
|---|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non | `14 < 14` est faux : dos a dos, aucune nuit commune (nuits {10,11,12,13} et {14,15}) |
| 10 → 14 janvier | 13 → 15 janvier | Oui | `13 < 14` et `15 > 10` : la nuit du 13 est commune |
| 10 → 20 janvier | 12 → 13 janvier | Oui | `12 < 20` et `13 > 10` : la periode 2 est incluse dans la periode 1 |
| 10 → 12 janvier | 10 → 12 janvier | Oui | `10 < 12` et `12 > 10` : memes nuits |

### Question 2 — Arrivee le jour d'un depart

Le jour du depart n'est pas une nuit : un sejour occupe `[arrivee, depart[`. Refuser une arrivee le jour d'un depart ferait perdre une journee de location entre chaque client. Exemple reel : un client quitte le bungalow le matin du 16 janvier, le menage est fait dans la journee, et un autre client arrive l'apres-midi du 16 janvier. Les deux sejours ne partagent aucune nuit, donc la disponibilite doit accepter cette arrivee.

### Question 3 — « Non cumulable » (R10) et « non applicable » (R9)

Dans l'exemple C, les deux remises sont **applicables** : 7 nuits donnent droit a 10 % de remise de longue duree et Faly a 5 sejours termines, donc 8 % de fidelite. R10 dit qu'elles ne se **cumulent pas** : on compare deux remises candidates et on applique seulement la plus forte, ici 10 % (longue duree) plutot que 8 % (fidelite).

Dans l'exemple E, le sejour est en haute saison : R9 dit que la remise de fidelite **ne s'applique pas** du tout, meme si Faly a 5 sejours termines. Elle n'est meme pas une candidate. Et la remise de longue duree ne s'applique pas non plus car 5 nuits < 7. Il n'y a donc aucune remise.

« Non cumulable » compare deux remises applicables et garde la plus forte ; « non applicable » exclut une remise des le depart a cause d'une condition (ici la presence d'une nuit de haute saison).

### Question 4 — Taxe de sejour de l'exemple F

Exemple F : Baobab, 14 nuits, 2 adultes. La taxe de sejour est de 2 000 Ar par adulte et par nuit, **comptee sur les 7 premieres nuits seulement** (R11) : `2 adultes × 7 nuits × 2 000 = 28 000 Ar`. Les 7 nuits suivantes ne sont pas taxees et les enfants sont exoneres. On ne fait donc pas `2 × 14 × 2 000 = 56 000`.

### Question 7 — Double reservation entre verification et insertion

Sans verrou, la verification et l'insertion ne forment pas un bloc atomique :
1. le client 1 verifie la disponibilite du bungalow -> libre ;
2. le client 2 verifie la disponibilite au meme moment -> libre aussi, car la reservation du client 1 n'est pas encore inseree ;
3. le client 1 insere sa reservation `CONFIRMEE` et valide (`COMMIT`) ;
4. le client 2 insere sa reservation `CONFIRMEE` (il a deja « verifie ») et valide -> deux reservations confirmees se chevauchent sur le meme bungalow.

Avec `BEGIN IMMEDIATE`, la transaction prend le verrou d'ecriture des le debut. Quand le client 1 a commence sa transaction, le client 2 ne peut pas ouvrir la sienne (`BEGIN IMMEDIATE` attend ou echoue selon `busy_timeout`). Apres le `COMMIT` du client 1, le client 2 demarre enfin sa transaction, refait la verification dans `Reservation::reserver()` et voit la reservation du client 1 : elle est refusee (« Ce bungalow est deja occupe sur ces dates »). La verification et l'insertion forment ainsi une seule operation atomique. Le script `concurrence.php` le montre : sans verrou, 2 reservations `CONFIRMEE` sur le meme creneau ; avec la methode protegee, une seule.

## Bogue le plus instructif

Symptome : dans `concurrence.php` sans verrou, deux reservations `CONFIRMEE` etaient enregistrees sur le meme bungalow et le meme creneau.
Cause : la verification de disponibilite et l'insertion etaient deux operations separees ; les deux connexions lisaient « libre » avant que l'une ait insere.
Correction : `Reservation::reserver()` ouvre `BEGIN IMMEDIATE` avant la verification et ne relache le verrou qu'au `COMMIT` (ou `ROLLBACK`), ce qui rend le controle et l'insertion atomiques.
Verification : `php concurrence.php` montre 2 reservations sans verrou, puis 1 seule avec la methode protegee.

