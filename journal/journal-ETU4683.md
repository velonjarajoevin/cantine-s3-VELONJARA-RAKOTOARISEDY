# Journal de travail : ETU4683

- **Nom et prénom** : VELONJARA Mohadjy Joevin
- **Numéro d'étudiant** : ETU4683
- **Rôle dans le binôme** : A
<<<<<<< HEAD
- **Dépôt** : https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY
- **Binôme** : RAKOTOARISEDY Elisoa Andrea (ETU4698)
=======
- **Dépôt** : https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY.git
- **Binôme** :RAKOTOARISEDY Elisoa Andrea (ETU4698)
>>>>>>> 01ba268b34f2f8eaffc5ef71125c3289c760624e

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Accueil Flight : affichage sans base présente et lecture de SQLite quand la base existe | [74be710](https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY/commit/74be7107a7ebe5ba782d73aed9cc4227f1872e3c) | Aucun cas N1/N2 vérifié sur ce commit | Non renseignée |
| 2026-12-18 | Niveaux 1 et 2 : routes de réservation et d'annulation, règles R1 à R8, calcul du prix séparé | Non commité | N1-11, N1-19, N2-09, N2-14 (requêtes HTTP sur une copie temporaire de la base) | Relecture croisée avec ETU4698 à faire |

## Vérifications et points à terminer

- L'accueil répond en HTTP 200 et affiche les données de la base de démonstration.
- Les cas N1-11 et N1-19 sont refusés sans créer de réservation.
- Le cas N2-09 enregistre le montant attendu de 467 800 Ar.
- Le cas N2-14 annule la réservation en conservant sa ligne et en enregistrant un remboursement de 202 500 Ar.
- Les autres jeux d'essai et la relecture croisée restent à effectuer avant de déclarer les niveaux terminés.
