# Journal de travail : ETU4698

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : RAKOTOARISEDY Elisoa Andrea 
- **Numéro d'étudiant** : ETU4698
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY.git
- **Binôme** : VELONJARA Mohadjy Joevin (ETU4683)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:39 | Clone depot | 2229ee9 |  |  |
| 2026-12-18 15:18 | T3 : R3 (délai) et R4 (disponibilité) dans src/Disponibilite.php (essai avec bin/essai-b.php) | 01ba268 | N1-15 à N1-24 par script bin/essai-b.php | À faire : mon binôme teste sur la page |
| 2026-12-18 15:55 | T3 : R3 et R4 dans src/Disponibilite.php, branchées dans POST /reserver | bcfd831 | N1-15 à N1-24, ceux réellement passés |  |
| 2026-12-18 14:14 | T4 : jeux d'essai du niveau 1 et correction de la constante CAPACITE_JOUR | ea6d72a | N1-01 à N1-24 : 24 OK sur 24 (R1 : N1-01 à N1-09 ; R2 : N1-10 à N1-14 ; R3 : N1-15 à N1-17 ; R4 : N1-18 à N1-24) | B a relu le code de A (R1, R2 dans public/index.php) : conforme à l'énoncé. Remarque : la validation des couverts accepte seulement les chiffres ([0-9]+), ce qui refuse bien « abc » et « 12,5 ». |

## Difficultés rencontrées

- Pendant T4, le script bin/essai-b.php s'arrêtait à N1-18 avec « Undefined constant App\Disponibilite::CAPACITE_JOUR ». Cause : la constante était déclarée capacite_jour (minuscules) mais utilisée avec self::CAPACITE_JOUR, et PHP distingue les majuscules et les minuscules pour les constantes. Solution : renommer la déclaration en CAPACITE_JOUR dans src/Disponibilite.php (une seule ligne). Après correction : N1-18 à N1-24 passent.
- 

## Apprentissages

- Les noms de constantes de classe sont sensibles à la casse en PHP ; un test sur la page, pas seulement sur le script, aurait montré l'erreur plus tôt.
- Il faut relancer php bin/init-db.php avant chaque cas pour que les cas ne s'influencent pas (c'est ce que fait bin/essai-n1.sh).
- 