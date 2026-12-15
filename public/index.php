<?php
// Point d'entrée unique de l'application FlightPHP.
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// Accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

// Étape 2 : produits d'une catégorie (la vue produits existante est conservée).
Flight::route('/categorie/@id', function ($id) {
    $stmt = Flight::db()->prepare('SELECT * FROM categorie WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $categorie = $stmt->fetch();

    if (!$categorie) {
        Flight::halt(404, 'Catégorie introuvable.');
    }

    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = :id ORDER BY id DESC');
    $stmt->execute([':id' => (int) $id]);
    page('produits', [
        'titre' => 'Produits - ' . $categorie['nom'],
        'categorie' => $categorie,
        'produits' => $stmt->fetchAll(),
    ]);
});

// Étape 3 : détail d'un produit.
Flight::route('/produit/@id', function ($id) {
    $produit = get_produit($id);
    if (!$produit) {
        Flight::halt(404, 'Produit introuvable.');
    }
    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit]);
});

// Étape 4 : liste des produits.
Flight::route('/admin/produits', function () {
    page('admin/produits', [
        'titre' => 'Gestion des produits',
        'produits' => liste_produits(),
    ]);
});

// Étape 4 : formulaire et traitement d'ajout.
Flight::route('GET /admin/produit/ajouter', function () {
    page('admin/produit_form', ['titre' => 'Ajouter un produit', 'mode' => 'ajout']);
});
Flight::route('POST /admin/produit/ajouter', function () {
    $resultat = traiter_formulaire_produit();
    if ($resultat['erreurs']) {
        page('admin/produit_form', [
            'titre' => 'Ajouter un produit', 'mode' => 'ajout',
            'erreurs' => $resultat['erreurs'], 'valeurs' => $resultat['valeurs'],
        ]);
        return;
    }
    ajouter_produit($resultat['donnees']);
    Flight::redirect('/admin/produits?message=ajoute');
});

// Étape 5 : chargement du produit à modifier.
Flight::route('GET /admin/produit/modifier/@id', function ($id) {
    $produit = get_produit($id);
    if (!$produit) {
        Flight::halt(404, 'Produit introuvable.');
    }
    page('admin/produit_form', [
        'titre' => 'Modifier ' . $produit['nom'],
        'mode' => 'edition',
        'produit' => $produit,
    ]);
});

// Étape 5 : traitement de la modification.
Flight::route('POST /admin/produit/modifier/@id', function ($id) {
    $produit = get_produit($id);
    if (!$produit) {
        Flight::halt(404, 'Produit introuvable.');
    }
    $resultat = traiter_formulaire_produit($produit);
    if ($resultat['erreurs']) {
        page('admin/produit_form', [
            'titre' => 'Modifier ' . $produit['nom'],
            'mode' => 'edition', 'produit' => $produit,
            'erreurs' => $resultat['erreurs'], 'valeurs' => $resultat['valeurs'],
        ]);
        return;
    }
    modifier_produit($id, $resultat['donnees']);
    Flight::redirect('/admin/produits?message=modifie');
});

/** Valide les champs POST et traite le téléversement facultatif de la photo. */
function traiter_formulaire_produit($produitExistant = null)
{
    $valeurs = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prix' => trim($_POST['prix'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'note' => trim($_POST['note'] ?? ''),
        'categorie_id' => trim($_POST['categorie_id'] ?? ''),
    ];
    $erreurs = [];

    if ($valeurs['nom'] === '') $erreurs[] = 'Le nom du produit est obligatoire.';
    if ($valeurs['prix'] === '' || !is_numeric($valeurs['prix']) || (float) $valeurs['prix'] < 0) {
        $erreurs[] = 'Le prix doit être un nombre positif ou nul.';
    }
    if ($valeurs['note'] !== '' && (!ctype_digit($valeurs['note']) || (int) $valeurs['note'] < 1 || (int) $valeurs['note'] > 5)) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }

    $catStmt = Flight::db()->prepare('SELECT COUNT(*) FROM categorie WHERE id = :id');
    $catStmt->execute([':id' => (int) $valeurs['categorie_id']]);
    if ($valeurs['categorie_id'] === '' || !$catStmt->fetchColumn()) {
        $erreurs[] = 'Veuillez choisir une catégorie valide.';
    }

    $photo = $produitExistant['photo'] ?? '';
    if (!$erreurs && isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $erreurs[] = 'Le téléversement de la photo a échoué.';
        } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            $erreurs[] = 'La photo ne doit pas dépasser 5 Mo.';
        } else {
            $mime = mime_content_type($_FILES['photo']['tmp_name']);
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            if (!isset($extensions[$mime])) {
                $erreurs[] = 'Format accepté : JPG, PNG, WEBP ou GIF.';
            } else {
                $nomFichier = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
                $dossier = __DIR__ . '/uploads';
                if (!is_dir($dossier)) mkdir($dossier, 0755, true);
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . '/' . $nomFichier)) {
                    $erreurs[] = 'Impossible d’enregistrer la photo.';
                } else {
                    $photo = '/uploads/' . $nomFichier;
                }
            }
        }
    }

    return [
        'erreurs' => $erreurs,
        'valeurs' => $valeurs,
        'donnees' => [
            'nom' => $valeurs['nom'],
            'prix' => (float) $valeurs['prix'],
            'description' => $valeurs['description'],
            'note' => $valeurs['note'] === '' ? null : (int) $valeurs['note'],
            'photo' => $photo,
            'categorie_id' => (int) $valeurs['categorie_id'],
        ],
    ];
}

Flight::start();
