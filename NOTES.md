# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | VELONJARA Mohadjy Joevin | ETU4683 | velonjarajoevin |
| Étudiant B | RAKOTOARISEDY Elisoa Andrea | ETU4698 | Elisoa-Rakotoarisedy |

Adresse du dépôt public : https://github.com/velonjarajoevin/cantine-s3-VELONJARA-RAKOTOARISEDY

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

Les règles de réservation sont contrôlées dans la route `POST /reserver`, dans l'ordre R1, R2, R3 puis R4. Le calcul du prix est séparé dans une fonction pour garder l'ordre base, majoration, remise et arrondi. L'annulation met à jour la réservation existante : elle ne la supprime pas.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés et les champs sont du texte libre pour les essais. Il faut donc refaire les vérifications en PHP avant d'enregistrer.
2. R4 additionne seulement les réservations dont le statut est `confirmee` et dont la période contient le jour vérifié. Si les annulations étaient comptées, la page pourrait refuser une réservation alors que des places sont disponibles.
3. L'ordre fixe permet d'afficher un seul message prévisible. Par exemple, si le nom est vide et les dates invalides, R1 s'affiche en premier.

### Niveau 2

1. Les Ariary sont conservés en entiers pour éviter les imprécisions des nombres à virgule. En PHP, `0.1 + 0.2 == 0.3` renvoie `false`, car ces valeurs ne sont pas représentées exactement en binaire.
2. Garder la ligne conserve l'historique de la réservation, son montant d'origine, sa date d'annulation et le remboursement. La supprimer ferait aussi perdre ces informations pour le suivi et les vérifications.
3. Une date passée en paramètre rend les essais reproductibles, quel que soit le jour où le serveur tourne. Elle permet aussi de vérifier facilement les limites de délai et de remboursement.
