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


    $dateDebut = $_POST['date_debut']?? '';
    $dateJour = $_POST['date_jour']?? '2026-03-02';


    $client = $_POST['client'] ?? '';
    $menu = $_POST['menu'] ?? '';
    $couverts = $_POST['couverts'] ?? '';
    $dateDebut = $_POST['date_debut'] ?? '';
    $dateFin = $_POST['date_fin'] ?? '';
    $dateJour = $_POST['date_jour'] ?? '';


    $message = null;
    $type = 'succes';
    $jour = new DateTimeImmutable($dateJour);
    $premierJour = new DateTimeImmutable($dateDebut);
    $erreur = verifierR1($client, $couverts, $menu, $pdo);

        

    if ($erreur !== null) {

        $message = $erreur;
        $type = 'erreur';
    } else {
        $erreur = verifierR2($dateDebut, $dateFin);
        if ($erreur !== "") {
            $message = $erreur;
            $type = 'erreur';
        }
        else{
            if(!verifierDelai($jour,$premierJour)){
                $message = "Reservation refuse(il faut reserver au moins deux jour en avance)";
                $type = 'erreur';
            }
            if($message === null){
                $message = "Reservation Effectue";
            }
        }
    }
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
    

   
    
});




// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).







Flight::start();


