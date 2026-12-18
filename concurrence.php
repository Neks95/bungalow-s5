<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Reservation;

$racine = __DIR__;
$chemin = sys_get_temp_dir() . '/bungalows_concurrence_' . getmypid() . '.sqlite';
@unlink($chemin);

function ouvrir(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');

    return $db;
}

function compterConflits(PDO $db, int $idBungalow, string $arrivee, string $depart): int
{
    $requete = $db->prepare(
        "SELECT COUNT(*)
         FROM reservation
         WHERE id_bungalow = :id
           AND statut = 'CONFIRMEE'
           AND arrivee < :depart
           AND depart > :arrivee"
    );
    $requete->execute([':id' => $idBungalow, ':depart' => $depart, ':arrivee' => $arrivee]);

    return (int) $requete->fetchColumn();
}

function insererSansVerrou(
    PDO $db,
    int $idBungalow,
    string $nom,
    string $email,
    string $arrivee,
    string $depart,
    string $jour
): void {
    $requete = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES
            (:id_bungalow, :nom_client, :email, :arrivee, :depart, 2, 0,
             'CONFIRMEE', 360000, 6000, 108000, :cree_le)"
    );
    $requete->execute([
        ':id_bungalow' => $idBungalow,
        ':nom_client' => $nom,
        ':email' => $email,
        ':arrivee' => $arrivee,
        ':depart' => $depart,
        ':cree_le' => $jour,
    ]);
}

$echecs = 0;

function controle(string $libelle, bool $ok): void
{
    global $echecs;
    if (!$ok) {
        $echecs++;
    }
    echo ($ok ? 'OK    ' : 'ECHEC ') . $libelle . PHP_EOL;
}

$db1 = null;
$db2 = null;

try {
    // Base temporaire : schéma + données de démonstration
    $init = ouvrir($chemin);
    $init->exec(file_get_contents($racine . '/schema.sql'));
    $init->exec(file_get_contents($racine . '/seed.sql'));
    $init = null;

    $db1 = ouvrir($chemin);
    $db2 = ouvrir($chemin);
    $jour = '2026-12-18';

    // ------------------------------------------------------------
    // (a) Vérification puis insertion SANS verrou : double réservation
    // ------------------------------------------------------------
    echo "(a) Sans verrou : deux connexions vérifient puis insèrent\n";

    $arriveeA = '2027-06-10';
    $departA  = '2027-06-13';

    controle('connexion 1 : créneau libre', compterConflits($db1, 1, $arriveeA, $departA) === 0);
    controle('connexion 2 : créneau libre aussi', compterConflits($db2, 1, $arriveeA, $departA) === 0);

    insererSansVerrou($db1, 1, 'Client A1', 'a1@exemple.mg', $arriveeA, $departA, $jour);
    insererSansVerrou($db2, 1, 'Client A2', 'a2@exemple.mg', $arriveeA, $departA, $jour);

    $nbA = compterConflits($db1, 1, $arriveeA, $departA);
    echo "  Réservations CONFIRMEE sur le même créneau : {$nbA}\n";
    controle('sans verrou : double réservation (2)', $nbA === 2);

    // ------------------------------------------------------------
    // (b) Méthode protégée Reservation::reserver() (BEGIN IMMEDIATE)
    // ------------------------------------------------------------
    echo "(b) Avec Reservation::reserver() : BEGIN IMMEDIATE\n";

    $arriveeB = '2027-06-15';
    $departB  = '2027-06-18';
    $saisie1 = [
        'id_bungalow' => 1, 'nom_client' => 'Client B1', 'email' => 'b1@exemple.mg',
        'arrivee' => $arriveeB, 'depart' => $departB, 'adultes' => 2, 'enfants' => 0,
    ];
    $saisie2 = [
        'id_bungalow' => 1, 'nom_client' => 'Client B2', 'email' => 'b2@exemple.mg',
        'arrivee' => $arriveeB, 'depart' => $departB, 'adultes' => 2, 'enfants' => 0,
    ];

    // La connexion 2 n'attend pas le verrou : elle doit échouer vite.
    $db2->exec('PRAGMA busy_timeout = 100');

    // Connexion 1 : transaction ouverte et réservation insérée mais non validée.
    $db1->exec('BEGIN IMMEDIATE');
    $r1 = (new Reservation($db1))->reserverSousVerrou($saisie1, $jour);
    controle('transaction 1 : réservation en cours (pas encore commitée)', $r1['ok'] === true);

    // Connexion 2 : tentative pendant que la transaction 1 tient le verrou.
    $r2 = (new Reservation($db2))->reserver($saisie2, $jour);
    echo '  Pendant la transaction 1 : ' . ($r2['ok'] ? 'ACCEPTEE' : 'REFUSEE')
        . ' — ' . ($r2['erreurs'][0] ?? '') . PHP_EOL;
    controle('seconde demande refusée pendant que la première est en cours', $r2['ok'] === false);

    // Connexion 1 valide sa réservation.
    $db1->exec('COMMIT');

    // Connexion 2 réessaie après le COMMIT.
    $r3 = (new Reservation($db2))->reserver($saisie2, $jour);
    echo '  Après COMMIT : ' . ($r3['ok'] ? 'ACCEPTEE' : 'REFUSEE')
        . ' — ' . ($r3['erreurs'][0] ?? '') . PHP_EOL;
    controle('seconde demande refusée après COMMIT (bungalow occupé)', $r3['ok'] === false);

    $nbB = compterConflits($db1, 1, $arriveeB, $departB);
    echo "  Réservations CONFIRMEE sur le créneau : {$nbB}\n";
    controle('avec le verrou : une seule réservation enregistrée', $nbB === 1);
} catch (Throwable $e) {
    echo 'Erreur du script : ' . $e->getMessage() . PHP_EOL;
    $echecs++;
} finally {
    try {
        if ($db1 instanceof PDO && $db1->inTransaction()) {
            $db1->exec('ROLLBACK');
        }
    } catch (Throwable) {
    }
    $db1 = null;
    $db2 = null;

    foreach ([$chemin, $chemin . '-wal', $chemin . '-shm'] as $fichier) {
        if (file_exists($fichier)) {
            @unlink($fichier);
        }
    }
}

echo $echecs === 0 ? 'Preuve de concurrence : OK' . PHP_EOL : "{$echecs} échec(s)." . PHP_EOL;
exit($echecs === 0 ? 0 : 1);