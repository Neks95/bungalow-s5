# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RAKOTOMANGA Nekena
**Numéro étudiant :** ETU4092
**Binôme avec :** RAHAINGOSON Ambina Tsiky Hasimbola (ETU4069)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h30 | OpenCode mode plan , deepseek V4.1 flash fast | Donne moi la classe Disponibilite avec les methodes (j'ai donne les signatures et le schema.sql) | gardee | rien | jeu d'essai sur les donnees deja en base via un fichier.php a la racine | `e2b4391` |
| 2 | 14h00 | chat gpt , GPT 5.2 | Explique moi le principe d'arrondissement au millieme et 0.5 vers le haut , comment appliquer a mes fonctions ? | gardee |aucun | | `20c31a2`|
| 3 | 14h07 | OpenCode mode plan , deepseek V4.1 flash fast | Genere moi la fonction qui va calculer devis en appelant tous les fonctions que j'ai fait + explication du code ligne par ligne| gardee | aucun || `ee6fa79`|
| 4 | 14h21 | OpenCode mode plan , deepseek V4.1 flash fast | Genere moi un fichier `verif-devis.php` temporaire pour tester rapidement dans le terminal qui se base sur la base actuelle avec des changements sous transactions | | | | |
|5|15h15| Chat gpt , GPT 5.2 | Comment faire une transcation en php ? | gardee | | | `df7537a`| 
|6| 15h25 | OpenCode mode plan , deepseek V4.1 flash fast , genere moi la fonction coeur qui va etre appeller par reserver() | gardee | aucun | | | `4e3258d` |
|7| 15h35 | OpenCode mode plan , deepseek V4.1 flash fast , genere moi un php pour prouver l'utilite de la transacation avec verrou lors d'une reservation . | gardee | aucun | |  |`02ad1f4`|

## Bilan personnel

Ce projet m'a appris a comprendre le race condition , deux personnes tente d'acceder a un meme chose en meme temps , il y aura une ambiguite
=> prendre le verrou AVANT de vérifier, et le garder jusqu'à ce que l'écriture soit validée (COMMIT).

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
