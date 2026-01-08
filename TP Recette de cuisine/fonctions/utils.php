<!-- Bonus 6 – Conversion des temps en minutes -->

<?php

function tempsEnMinutes($chaine) {
    $minutes = 0;

    // Cherche les heures
    if (preg_match('/(\d+)\s*heure/', $chaine, $matchHeure)) {
        $minutes += (int)$matchHeure[1] * 60;
    }

    // Cherche les minutes
    if (preg_match('/(\d+)\s*minute/', $chaine, $matchMinute)) {
        $minutes += (int)$matchMinute[1];
    }

    return $minutes;
}