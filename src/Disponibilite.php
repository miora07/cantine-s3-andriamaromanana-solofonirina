<?php
function verifierDelai($dateDuJour, $dateReservation){
    $ecart = $dateDuJour->diff($dateReservation)->days;

    if ($dateDuJour >= $dateReservation || $ecart < 2) {
        return false;
    }

    return true;
}

?>