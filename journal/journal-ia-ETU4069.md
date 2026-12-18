# Journal d'usage de l'IA individuel

**Nom et prénom :** RAHAINGOSON Ambina Tiky Hasimbola
**Numéro étudiant :** ETU004069
**Binôme avec :** RAKOTOMANGA Nekena (ETU004092)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11:30 | opencode , Big Pickle | aide moi a faire les verifications suivantes(je lui ai donne les contextes R1,R3,R4) | modifiee | la verification du nombre d'adulte etait dans la methode de verification de la duree du sejour, je l'ai mis avec la methode de verificationd de la capacite| jeu d'essai precise dans journal-ETU et relecture + modification de code|d3c07aa|
| 2 | 13:20 | opencode, DeepSeek | comment extraire le jour et le mois dans la date |gardeee | | relecture | 8a9e5a6 |
| 3 | 13:45 | opencode, DeepSeek | comment savoir qu'un jour est compris dans le weekend| gardee | | relecture | |
| 4 | 14:44 | opencode, DeepSeek | Fais un fichier de service avec une fonction pour traiter le calcul de devis avec toutes les validations(c'est cette methode qu'on appelera dans la route en guise de controller)| gardee | | relecture | d104429 |
| 5 | 15:44 | opencode, DeepSeek | donne moi la fonction annuler() je lui ai expliquer le contexte et les regles a respecter pour une annulation| gardee | | relecture | ef18b84 |


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : 
il a mis des regles metiers dans la route, je l'ai repere car il m'a donne le code a mettre dans index.php sans que je ne lui demande pour la route

2. Une chose comprise grâce à elle : 
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R7

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
