<?php

function liste_categories()
{
    $db = Flight::db();

    $sql = "SELECT * FROM categorie ORDER BY id";

    return $db->query($sql)->fetchAll();
}