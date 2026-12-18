<?php
function verifierDelai($dateDuJour, $dateReservation){
    $ecart = $dateDuJour->diff($dateReservation)->days;

    if ($dateDuJour >= $dateReservation || $ecart < 2) {
        return false;
    }

    return true;
}


function verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts){
    $requete = $pdo->prepare("
        SELECT COALESCE(SUM(couverts), 0)
        FROM reservations
        WHERE statut = 'confirmee'
        AND date_debut <= :jour
        AND date_fin >= :jour
    ");

    $dateActuelle = new DateTimeImmutable($dateDebut);
    $derniereDate = new DateTimeImmutable($dateFin);

    while ($dateActuelle <= $derniereDate) {
        $jour = $dateActuelle->format('Y-m-d');
        $requete->execute([
            ':jour' => $jour
        ]);

        $total = (int) $requete->fetchColumn();
        if ($total + $couverts > 120) {
            return false;
        }

        $dateActuelle = $dateActuelle->modify('+1 day');
    }

    return true;
}

?>