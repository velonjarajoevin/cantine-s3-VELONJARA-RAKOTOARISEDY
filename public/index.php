<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

$lireChamp = static function (array $donnees, string $champ): string {
    $valeur = $donnees[$champ] ?? '';
    return is_scalar($valeur) ? trim((string) $valeur) : '';
};

$lireDate = static function (string $valeur): ?DateTimeImmutable {
    if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $valeur) !== 1) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);
    $erreurs = DateTimeImmutable::getLastErrors();

    if ($date === false || ($erreurs !== false && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0))) {
        return null;
    }

    return $date->format('Y-m-d') === $valeur ? $date : null;
};

$formaterAriary = static fn (int $montant): string => number_format($montant, 0, '', ' ') . ' Ar';

$calculerMontant = static function (int $couverts, int $nombreJours, int $prixCouvert, int $ecart): int {
    $nombreRepas = $couverts * $nombreJours;
    $prixBase = $nombreRepas * $prixCouvert;
    $montant = $prixBase;

    if ($ecart >= 2 && $ecart <= 4) {
        $montant += intdiv($prixBase * 10, 100);
    }
    if ($nombreRepas >= 100) {
        $montant -= intdiv($montant * 10, 100);
    }

    return intdiv($montant + 99, 100) * 100;
};

// Affiche l'accueil avec les données actuelles de la base.
$afficherAccueil = static function (
    ?string $message = null,
    string $type = 'succes',
    array $saisie = [],
    string $dateJour = '2026-03-02'
): void {
    $reservations = [];
    $menus = [];

    // La page peut aussi s'afficher avant la création de la base SQLite.
    if (is_file(Database::cheminParDefaut())) {
        $pdo = Database::connexion();
        $reservations = $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll();
        $menus = $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll();
    }

    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
};

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', static function () use ($afficherAccueil): void {
    $afficherAccueil();
});

// R1 à R7 : contrôle, calcul du prix et enregistrement d'une réservation.
Flight::route('POST /reserver', static function () use ($lireChamp, $lireDate, $formaterAriary, $calculerMontant, $afficherAccueil): void {
    $donnees = Flight::request()->data->getData();
    $saisie = [
        'client' => $lireChamp($donnees, 'client'),
        'menu' => $lireChamp($donnees, 'menu'),
        'couverts' => $lireChamp($donnees, 'couverts'),
        'date_debut' => $lireChamp($donnees, 'date_debut'),
        'date_fin' => $lireChamp($donnees, 'date_fin'),
    ];
    $dateJour = $lireChamp($donnees, 'date_jour') ?: '2026-03-02';

    $client = $saisie['client'];
    $couvertsTexte = $saisie['couverts'];
    $menuCode = $saisie['menu'];
    $pdo = Database::connexion();

    // R1 : nom, couverts et menu.
    $longueurClient = preg_match_all('/./us', $client);
    if ($client === '' || $longueurClient === false || $longueurClient > 40) {
        $afficherAccueil('R1 : le nom doit contenir de 1 à 40 caractères.', 'erreur', $saisie, $dateJour);
        return;
    }

    if (preg_match('/\A[0-9]+\z/', $couvertsTexte) !== 1) {
        $afficherAccueil('R1 : les couverts doivent être un entier entre 1 et 50.', 'erreur', $saisie, $dateJour);
        return;
    }

    $couverts = (int) $couvertsTexte;
    if ($couverts < 1 || $couverts > 50) {
        $afficherAccueil('R1 : les couverts doivent être un entier entre 1 et 50.', 'erreur', $saisie, $dateJour);
        return;
    }

    $menuStatement = $pdo->prepare('SELECT code, prix FROM menus WHERE code = ?');
    $menuStatement->execute([$menuCode]);
    $menu = $menuStatement->fetch();
    if ($menu === false) {
        $afficherAccueil('R1 : le menu choisi n’existe pas.', 'erreur', $saisie, $dateJour);
        return;
    }

    // R2 : dates valides, ordre correct et période de cinq jours maximum.
    $dateDuJour = $lireDate($dateJour);
    $dateDebut = $lireDate($saisie['date_debut']);
    $dateFin = $lireDate($saisie['date_fin']);
    if ($dateDuJour === null || $dateDebut === null || $dateFin === null) {
        $afficherAccueil('R2 : les dates doivent exister et respecter le format AAAA-MM-JJ.', 'erreur', $saisie, $dateJour);
        return;
    }

    if ($dateFin < $dateDebut) {
        $afficherAccueil('R2 : la date de fin ne peut pas précéder la date de début.', 'erreur', $saisie, $dateJour);
        return;
    }

    $nombreJours = (int) $dateDebut->diff($dateFin)->days + 1;
    if ($nombreJours > 5) {
        $afficherAccueil('R2 : une réservation ne peut pas dépasser 5 jours.', 'erreur', $saisie, $dateJour);
        return;
    }

    // R3 : il faut au moins deux jours pour préparer la commande.
    if ($dateDebut < $dateDuJour->modify('+2 days')) {
        $afficherAccueil('R3 : la réservation doit commencer au moins deux jours après la date du jour.', 'erreur', $saisie, $dateJour);
        return;
    }

    $ecart = (int) $dateDuJour->diff($dateDebut)->days;

    // R4 : vérifier chaque jour, en ignorant les réservations annulées.
    $placesJour = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0) FROM reservations
         WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"
    );
    for ($jour = $dateDebut; $jour <= $dateFin; $jour = $jour->modify('+1 day')) {
        $date = $jour->format('Y-m-d');
        $placesJour->execute([$date, $date]);
        if ((int) $placesJour->fetchColumn() + $couverts > 120) {
            $afficherAccueil('R4 : il ne reste pas assez de places le ' . $date . '.', 'erreur', $saisie, $dateJour);
            return;
        }
    }

    // R5, R6 et R7 : calcul séparé du prix pour garder l'ordre base → express → remise → arrondi.
    $montant = $calculerMontant($couverts, $nombreJours, (int) $menu['prix'], $ecart);

    $insert = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (?, ?, ?, ?, ?, ?, 'confirmee', ?)"
    );
    $insert->execute([
        $client,
        $menuCode,
        $couverts,
        $saisie['date_debut'],
        $saisie['date_fin'],
        $montant,
        $dateJour,
    ]);

    $afficherAccueil(
        'Réservation confirmée. Montant à payer : ' . $formaterAriary($montant) . '.',
        'succes',
        [],
        $dateJour
    );
});

// R8 : annuler une réservation et calculer son remboursement.
Flight::route('POST /annuler/@id', static function (string $id) use ($lireChamp, $lireDate, $formaterAriary, $afficherAccueil): void {
    $donnees = Flight::request()->data->getData();
    $dateJour = $lireChamp($donnees, 'date_jour') ?: '2026-03-02';
    $dateAnnulation = $lireDate($dateJour);

    if ($dateAnnulation === null) {
        $afficherAccueil('R8 : la date du jour doit être une date valide au format AAAA-MM-JJ.', 'erreur', [], $dateJour);
        return;
    }

    $pdo = Database::connexion();
    $reservationStatement = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
    $reservationStatement->execute([ctype_digit($id) ? (int) $id : 0]);
    $reservation = $reservationStatement->fetch();

    if ($reservation === false) {
        $afficherAccueil('R8 : cette réservation n’existe pas.', 'erreur', [], $dateJour);
        return;
    }
    if ($reservation['statut'] !== 'confirmee') {
        $afficherAccueil('R8 : cette réservation est déjà annulée.', 'erreur', [], $dateJour);
        return;
    }

    $dateDebut = $lireDate($reservation['date_debut']);
    if ($dateDebut === null || $dateDebut < $dateAnnulation) {
        $afficherAccueil('R8 : une réservation déjà commencée ne peut pas être annulée.', 'erreur', [], $dateJour);
        return;
    }

    $ecart = (int) $dateAnnulation->diff($dateDebut)->days;
    if ($ecart >= 7) {
        $pourcentage = 100;
    } elseif ($ecart >= 3) {
        $pourcentage = 50;
    } else {
        $pourcentage = 0;
    }

    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
    $annuler = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = ?, remboursement = ?
         WHERE id = ? AND statut = 'confirmee'"
    );
    $annuler->execute([$dateJour, $remboursement, (int) $id]);

    $afficherAccueil(
        'Réservation n°' . $id . ' annulée. Remboursement : ' . $formaterAriary($remboursement) . '.',
        'succes',
        [],
        $dateJour
    );
});

Flight::start();
