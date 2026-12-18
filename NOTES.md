# Notes du binôme

**Binôme :** RAHAINGOSON Ambina Tsiky Hasimbola  (A) et RAKOTOMANGA Nekena(B)
**Groupe / classe :P18 B**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |R1,R3,R4|R2|
| 2 | R5,R6,R7|R8 a R12 |
| 3 | | |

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

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
