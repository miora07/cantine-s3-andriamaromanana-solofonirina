<?php

function verifierR1($client, $couverts, $menu, $db){
    $client = trim($client);

    if ($client == "" || mb_strlen($client) > 40) {
        return "R1 : Nom du client invalide.";
    }

    
    if (!ctype_digit($couverts)) {
        return "R1 : Les couverts doivent être un entier.";
    }

    $couverts = (int) $couverts;

    if ($couverts < 1 || $couverts > 50) {
        return "R1 : Les couverts doivent être entre 1 et 50.";
    }

    
    $stmt = $db->prepare("SELECT code FROM menus WHERE code = ?");
    $stmt->execute([$menu]);

    if (!$stmt->fetch()) {
        return "R1 : Menu inexistant.";
    }

    return null;
}
function dateValide($date){
    $d = DateTime::createFromFormat('!Y-m-d', $date);

    $resultat = false;

    if ($d !== false && $d->format('Y-m-d') === $date) {
        $resultat = true;
    }

    return $resultat;
}

function verifierR2($dateDebut, $dateFin)
{
    $erreur = "";

    if (!dateValide($dateDebut) || !dateValide($dateFin)) {
        $erreur = "R2 : Date invalide.";
    }

    
    elseif ($dateFin < $dateDebut) {
        $erreur = "R2 : La date de fin ne peut pas être avant la date de début.";
    }
    
    else {
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        $duree = $debut->diff($fin)->days + 1;

        if ($duree > 5) {
            $erreur = "R2 : La réservation ne peut pas dépasser 5 jours.";
        }
    }

    return $erreur;
}
