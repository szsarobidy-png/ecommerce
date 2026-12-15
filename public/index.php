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

// Étape 3 : interface de la fiche produit (sans lecture de la table produit pour le moment)
Flight::route('/produit/@id', function ($id) {
    page('fiche', ['titre' => 'Fiche produit']);
});

// Étapes 4 et 5 : interfaces du backoffice (formulaires non connectés à la base)
Flight::route('/admin/produits', function () {
    page('admin/produits', ['titre' => 'Gestion des produits']);
});

Flight::route('/admin/produit/ajouter', function () {
    page('admin/produit_form', ['titre' => 'Ajouter un produit', 'mode' => 'ajout']);
});

Flight::route('/admin/produit/modifier/@id', function ($id) {
    page('admin/produit_form', ['titre' => 'Modifier un produit', 'mode' => 'edition']);
});

Flight::start();
