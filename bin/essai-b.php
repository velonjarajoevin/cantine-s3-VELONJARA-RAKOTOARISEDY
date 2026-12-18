<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

$pdo = Database::connexion();

// $refuseAttendu = true si le cas doit être refusé
function verifie(string $nom, ?string $resultat, bool $refuseAttendu): void
{
    $refuse = $resultat !== null;
    echo ($refuse === $refuseAttendu ? 'OK     ' : 'ECHEC  ') . $nom . ' => ' . var_export($resultat, true) . "\n";
}

verifie('N1-15 début le jour même', Disponibilite::delai('2026-03-02', '2026-03-02'), true);
verifie('N1-16 début demain',       Disponibilite::delai('2026-03-03', '2026-03-02'), true);
verifie('N1-17 dans 2 jours',       Disponibilite::delai('2026-03-04', '2026-03-02'), false);

verifie('N1-18 110+10',             Disponibilite::verifier($pdo, 10, '2026-03-11', '2026-03-11'), false);
verifie('N1-19 110+11',             Disponibilite::verifier($pdo, 11, '2026-03-11', '2026-03-11'), true);
verifie('N1-20 3 jours, juste',     Disponibilite::verifier($pdo, 10, '2026-03-12', '2026-03-14'), false);
verifie('N1-21 3 jours, dépassé',   Disponibilite::verifier($pdo, 11, '2026-03-12', '2026-03-14'), true);
verifie('N1-22 annulée ignorée',    Disponibilite::verifier($pdo, 40, '2026-03-10', '2026-03-10'), false);
verifie('N1-23 plusieurs résa',     Disponibilite::verifier($pdo, 11, '2026-03-08', '2026-03-12'), true);
verifie('N1-24 période libre',      Disponibilite::verifier($pdo, 50, '2026-03-20', '2026-03-22'), false);
