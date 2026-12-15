<?php
// public/index.php : point d'entrée unique (routes)
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/models/categorie.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

// Étape 2 : liste des produits d'une catégorie (page vide pour l'instant)
Flight::route('/categorie/@id', function ($id) {
    page('produits', ['titre' => 'Produits']);
});

// Étape 3 : fiche produit (page vide pour l'instant)
Flight::route('/produit/@id', function ($id) {
    page('fiche', ['titre' => 'Fiche produit']);
});

Flight::start();
