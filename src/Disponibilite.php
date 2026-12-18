<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

class Disponibilite{
    public const CAPACITE_JOUR = 120;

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
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        for ($jour = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut); $jour <= $fin; $jour = $jour->modify('+1 day')) {
            $date = $jour->format('Y-m-d');
            if (self::couvertsReserves($pdo, $date) + $couverts > self::CAPACITE_JOUR) {
                return "R4 : il ne reste pas assez de places le $date.";
            }
        }

        return null;
    }

    // Couverts déjà réservés (réservations confirmées) un jour donné.
    private static function couvertsReserves(PDO $pdo, string $jour): int{
        $requete = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"
        );
        $requete->execute([$jour, $jour]);

        return (int) $requete->fetchColumn();
    }
}
