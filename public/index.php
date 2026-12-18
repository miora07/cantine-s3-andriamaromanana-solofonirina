<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/ControleValidations.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});
Flight::route('POST /reserver', function () {

    $pdo = Database::connexion();

    // 1. Récupérer les données du formulaire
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
    }

    
    else {
        $erreur = verifierR2($dateDebut, $dateFin);

        if ($erreur !== "") {
            $message = $erreur;
        }
    }

});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
