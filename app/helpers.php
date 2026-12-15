<?php
// app/helpers.php : fonctions communes

/**
 * Rend une vue dans le layout commun.
 * Le header reçoit toujours $categories (menu issu de la base).
 */
function page($vue, $donnees = [])
{
    $donnees['categories'] = liste_categories();
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}
