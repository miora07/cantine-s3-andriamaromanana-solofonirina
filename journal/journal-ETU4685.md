# Journal de travail : ETU004685

- **Nom et prénom** : Solofonirina Sitraka Ny Aina Fitia
- **Numéro d'étudiant** : ETU004685
- **Rôle dans le binôme** : A
- **Dépôt** :https://github.com/miora07/cantine-s3-andriamaromanana-solofonirina
- **Binôme** : Andriamaromanana Miora (ETU004695)

## Journal des tâches

| N° | Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée |
|---|---|---|---|---|---|
| 1 | 2026-12-18 14:30 | Réalisation de la fonction de validation R1 (nom, couverts et menu). | x | N1-01, N1-02, N1-03, N1-04, N1-05, N1-06, N1-07, N1-08, N1-09 | Relecture de Miora. |
| 2 | 2026-12-18 14:50 | Réalisation de la fonction de validation R2 (format des dates, dates existantes et durée). | x | N1-10, N1-11, N1-12, N1-13, N1-14 | Relecture de Miora. |
| 3 | 2026-12-18 15:00 | Intégration des validations R1 et R2 dans la route POST /reserver. | x | N1-01, N1-02, N1-03, N1-04, N1-05, N1-06, N1-07, N1-08, N1-09, N1-10, N1-11, N1-12, N1-13, N1-14 | Relecture croisée par Miora. |
| 4 | 2026-12-18 16:00 | Correction de l'affichage des messages d'erreur avec Flight::render(). | x | N1-01, N1-02, N1-03, N1-04, N1-05, N1-06, N1-07, N1-08, N1-09, N1-10, N1-11, N1-12, N1-13, N1-14 | Vérification avec Miora. |

## Difficultés rencontrées

Difficultés à afficher les messages d'erreur après les validations. Le problème venait des variables mal transmises dans Flight::render(). Nous avons corrigé cela en utilisant les variables $message et $type.

## Apprentissages

J'ai appris à créer des fonctions de validation en PHP .J'ai aussi appris à connecter les validations R1 et R2 à une route POST avec Flight.
