<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

require_once __DIR__ . '/../src/ReglesValidations.php';

Flight::set('flight.views.path', __DIR__ . '/../views');

// PAGE D'ACCUEIL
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


    $client = $_POST['client'] ?? '';
    $menu = $_POST['menu'] ?? '';
    $couverts = $_POST['couverts'] ?? '';
    $dateDebut = $_POST['date_debut'] ?? '';
    $dateFin = $_POST['date_fin'] ?? '';
    $dateJour = $_POST['date_jour'] ?? '';

    $message = "";
    $type = "erreur";


    $erreur = verifierR1($client, $couverts, $menu, $pdo);

    if ($erreur !== null) {

        $message = $erreur;

    } else {


        $erreur = verifierR2($dateDebut, $dateFin);

        if ($erreur !== "") {
            $message = $erreur;
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ],
        'dateJour' => $dateJour,
    ]);

});



Flight::start();
