# Journal de travail : ETU004685

- **Nom et prénom** : Solofonirina Sitraka Ny Aina Fitia
- **Numéro d'étudiant** : ETU004685
- **Rôle dans le binôme** : A
- **Dépôt** :
- **Binôme** : Andriamaromanana Miora (ETU004695)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée |
|---|---|---|---|---|
| 2026-12-18 14:30 | Réalisation de la fonction de validation R1 (nom, couverts et menu). | x | x | Relecture de Miora. |
| 2026-12-18 14:50 | Réalisation de la fonction de validation R2 (dates et durée). | x | x | Relecture de Miora. |
| 2026-12-18 15:50 | Correction et intégration des validations dans la route POST /reserver. | x | x | Relecture de R3 par Miora. |

## Difficultés rencontrées

Nous avons eu des difficultés à afficher les messages d'erreur après les validations. Le problème venait des variables mal transmises dans Flight::render(). Nous avons corrigé cela en utilisant les variables $message et $type.

## Apprentissages

J'ai appris à créer des fonctions de validation en PHP et à utiliser PDO pour vérifier les menus dans la base de données. J'ai aussi appris à connecter les validations R1 et R2 à une route POST avec Flight.
