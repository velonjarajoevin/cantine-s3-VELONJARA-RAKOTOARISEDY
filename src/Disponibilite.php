<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

class Disponibilite{
    public const capacite_jour = 120;

    // R3 : retourne null si OK, sinon le message d'erreur.
    public static function delai(string $dateDebut, string $dateJour): ?string{
        // 1. transformer les textes en vraies dates
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $jour  = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);

        // 2. nombre de jours entre la date du jour et le début
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        // 3. si moins de 2 jours : refus
        if ($ecart < 2) {
            return "R3 : la réservation doit commencer au moins 2 jours après la date du jour.";
        }

        // 4. sinon : tout va bien
        return null;
    }

    // R4 : retourne null si OK, sinon le message d'erreur. */
    public static function verifier(PDO $pdo, int $couverts, string $dateDebut, string $dateFin): ?string{
        return null;
    }

    // Couverts déjà réservés (réservations confirmées) un jour donné. */
    private static function couvertsReserves(PDO $pdo, string $jour): int{
        return 0;
    }
}
