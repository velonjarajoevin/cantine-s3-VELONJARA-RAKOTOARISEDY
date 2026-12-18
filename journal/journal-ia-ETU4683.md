# Journal IA : ETU4683

- **Nom et prénom** : VELONJARA Mohadjy Joevin
- **Numéro d'étudiant** : ETU4683

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Codex | Rendre l'accueil Flight accessible sans base SQLite et afficher les menus/réservations lorsque la base existe. | **Gardée et adaptée** aux chemins et à la vue du projet. La route utilise [Database::connexion()](../src/Database.php) quand [data/cantine.db](../data/cantine.db) existe et affiche une page vide sinon. | GET `/` : HTTP 200 ; l'accueil affiche les 2 menus et les 10 réservations de démonstration. | [74be710](https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY/commit/74be7107a7ebe5ba782d73aed9cc4227f1872e3c) |
| 2 | 2026-12-18 | Codex | Mettre en œuvre les niveaux 1 et 2 de [ENONCE.md](../ENONCE.md) : validation et disponibilité R1–R4, prix R5–R7, annulation R8, et documenter les changements. | **Gardée et ajustée** : validations dans l'ordre, requêtes préparées, calcul du prix séparé, annulation par mise à jour du statut sans supprimer la ligne. | `php -l` et `git diff --check` ; HTTP sur copie temporaire : N1-11, N1-19, N2-09 (467 800 Ar), N2-14 (remboursement 202 500 Ar). Les autres cas restent à vérifier. | Non commité |
| 3 | 2026-12-18 | Codex | Vérifier les tâches indépendantes R3–R8 et corriger le fonctionnement R4. | Réponse gardée : les règles étaient déjà présentes ; correction de la casse de la constante de capacité, attendue en majuscules dans le contrôle R4. | Lecture du code uniquement ; essais à faire après la correction. | Non commité |

## Bilan

- Les résultats de l'IA ont été vérifiés sur quelques cas de l'énoncé ; ils ne remplacent pas le passage de tous les jeux d'essai.
- Je dois pouvoir expliquer l'ordre R1 → R2 → R3 → R4 et le calcul base → majoration → remise → arrondi.
