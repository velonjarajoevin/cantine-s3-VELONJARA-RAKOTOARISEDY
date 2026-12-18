<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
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
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
