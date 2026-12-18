<?php
declare(strict_types=1);

// Preuve de concurrence : deux connexions SQLite sur le même fichier.  Lancer : php concurrence.php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

const BUNGALOW = 2;                  // Vanille
const ARRIVEE = '2027-04-01';
const DEPART = '2027-04-04';
const JOUR = '2026-12-18';

/** Crée un fichier de base temporaire (schéma + données). Une base en mémoire ne se partage pas entre connexions. */
function baseTemporaire(): string
{
    $fichier = sys_get_temp_dir() . '/concurrence-' . uniqid() . '.sqlite';
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
    return $fichier;
}

function connexion(string $fichier): PDO
{
    // Attente maximale de 1 seconde si la base est verrouillée.
    $db = new PDO('sqlite:' . $fichier, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 1,
    ]);
    $db->exec('PRAGMA foreign_keys = ON');
    return $db;
}

function inserer(PDO $db, string $nom): void
{
    $db->prepare(
        "INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
         VALUES (?, ?, ?, ?, ?, 2, 0, 'CONFIRMEE', 500000, 12000, 150000, ?)"
    )->execute([BUNGALOW, $nom, strtolower($nom) . '@exemple.mg', ARRIVEE, DEPART, JOUR]);
}

function compter(PDO $db): int
{
    $st = $db->prepare("SELECT COUNT(*) FROM reservation WHERE id_bungalow = ? AND statut = 'CONFIRMEE' AND arrivee < ? AND depart > ?");
    $st->execute([BUNGALOW, DEPART, ARRIVEE]);
    return (int) $st->fetchColumn();
}

// (a) SANS verrou : vérification puis insertion, chacune de son côté.
echo "=== (a) Sans verrou ===\n";
$fichierA = baseTemporaire();
$c1 = connexion($fichierA);
$c2 = connexion($fichierA);
$libre1 = Disponibilite::estLibre($c1, BUNGALOW, ARRIVEE, DEPART);   // client 1 : libre
$libre2 = Disponibilite::estLibre($c2, BUNGALOW, ARRIVEE, DEPART);   // client 2 : libre aussi (rien n'est écrit)
echo 'Client 1 voit le bungalow libre : ' . ($libre1 ? 'oui' : 'non') . "\n";
echo 'Client 2 voit le bungalow libre : ' . ($libre2 ? 'oui' : 'non') . "\n";
if ($libre1) {
    inserer($c1, 'Client1');
}
if ($libre2) {
    inserer($c2, 'Client2');
}
echo 'Réservations confirmées sur les mêmes nuits : ' . compter($c1) . " -> double réservation obtenue.\n\n";
unset($c1, $c2);
unlink($fichierA);

// (b) AVEC BEGIN IMMEDIATE.
echo "=== (b) Avec BEGIN IMMEDIATE ===\n";
$fichierB = baseTemporaire();
$c1 = connexion($fichierB);
$c2 = connexion($fichierB);

$c1->exec('BEGIN IMMEDIATE');
echo "Client 1 : transaction ouverte, verrou d'écriture pris.\n";
try {
    $c2->exec('BEGIN IMMEDIATE');
    echo "Client 2 : transaction ouverte (inattendu : pas de verrou).\n";
    $c2->exec('ROLLBACK');
} catch (PDOException $e) {
    echo 'Client 2 : bloqué pendant que le client 1 travaille (' . $e->getMessage() . ").\n";
}
if (Disponibilite::estLibre($c1, BUNGALOW, ARRIVEE, DEPART)) {
    inserer($c1, 'Client1');
}
$c1->exec('COMMIT');
echo "Client 1 : réservation enregistrée, transaction terminée.\n";

// Le client 2 recommence avec la vraie méthode de réservation : il voit maintenant le bungalow occupé.
$resultat = Reservation::reserver($c2, [
    'id_bungalow' => BUNGALOW, 'nom_client' => 'Client2', 'email' => 'client2@exemple.mg',
    'arrivee' => ARRIVEE, 'depart' => DEPART, 'adultes' => 2, 'enfants' => 0,
], JOUR);
echo 'Client 2 recommence : ' . ($resultat['ok'] ? 'réservation acceptée (inattendu)' : 'refusé -> ' . implode(' ', $resultat['erreurs'])) . "\n";
echo 'Réservations confirmées sur les mêmes nuits : ' . compter($c1) . " -> une seule, pas de double réservation.\n";
unset($c1, $c2);
unlink($fichierB);
