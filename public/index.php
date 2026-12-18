<?php

declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
use App\Database;
require_once __DIR__ . '/../src/ReglesValidations.php';
require_once __DIR__ . '/../src/Disponibilite.php';
Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});


Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $dateDebut = $_POST['date_debut'] ?? '';
    $dateJour = $_POST['date_jour'] ?? '2026-03-02';
    $client = $_POST['client'] ?? '';
    $menu = $_POST['menu'] ?? '';
    $couverts = $_POST['couverts'] ?? '';
    $dateFin = $_POST['date_fin'] ?? '';
    $message = null;
    $type = 'succes';
    $erreur = verifierR1($client, $couverts, $menu, $pdo);
    try {
        if ($erreur !== null) {
            $message = $erreur;
            $type = 'erreur';
        } else {
            $erreur = verifierR2($dateDebut, $dateFin);
            if ($erreur !== "") {
                $message = $erreur;
                $type = 'erreur';
            } else {
                $jour = new DateTimeImmutable($dateJour);
                $premierJour = new DateTimeImmutable($dateDebut);  
                if (!verifierDelai($jour, $premierJour)) {
                    $message = "R3 : Réservation refusée (il faut réserver au moins deux jours en avance).";
                    $type = 'erreur';
                }
                if ($message === null) {
                  if (!verifierDisponibilite(
                        $pdo,
                        $dateDebut,
                        $dateFin,
                        (int) $couverts
                    )) {
                        $message = "R4 : Capacité maximale de 120 couverts dépassée.";
                        $type = 'erreur';
                    }
                }          
                if ($message === null) {
                    $message = "Réservation effectuée.";
                    $type = 'succes';   
                    $requete = $pdo->prepare("
                        INSERT INTO reservations (
                            client,
                            menu,
                            couverts,
                            date_debut,
                            date_fin,
                            montant,
                            statut,
                            date_reservation
                        )
                        VALUES (
                            :client,
                            :menu,
                            :couverts,
                            :date_debut,
                            :date_fin,
                            0,
                            'confirmee',
                            :date_reservation
                        )
                    ");
                    $requete->execute([
                        ':client' => trim($client),
                        ':menu' => $menu,
                        ':couverts' => (int) $couverts,
                        ':date_debut' => $dateDebut,
                        ':date_fin' => $dateFin,
                        ':date_reservation' => $dateJour
                    ]);
                }
            }
        }
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $message,
            'type' => $type,
            'saisie' => $_POST,
            'dateJour' => $dateJour,
        ]);
    } catch (Exception $e) {
        echo $e->getMessage();
    }
});
Flight::start();
