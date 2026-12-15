<?php

/** Retourne un produit avec le nom de sa catégorie. */
function get_produit($id)
{
    $sql = 'SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            LEFT JOIN categorie c ON c.id = p.categorie_id
            WHERE p.id = :id';
    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([':id' => (int) $id]);
    return $stmt->fetch() ?: null;
}

/** Liste tous les produits pour le backoffice. */
function liste_produits()
{
    $sql = 'SELECT p.*, c.nom AS categorie
            FROM produit p
            LEFT JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.id DESC';
    return Flight::db()->query($sql)->fetchAll();
}

/** Enregistre un nouveau produit et retourne son identifiant. */
function ajouter_produit($donnees)
{
    $sql = 'INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
            VALUES (:nom, :prix, :description, :note, :photo, :categorie_id)';
    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([
        ':nom' => $donnees['nom'],
        ':prix' => $donnees['prix'],
        ':description' => $donnees['description'],
        ':note' => $donnees['note'],
        ':photo' => $donnees['photo'],
        ':categorie_id' => $donnees['categorie_id'],
    ]);
    return (int) Flight::db()->lastInsertId();
}

/** Met à jour un produit existant. */
function modifier_produit($id, $donnees)
{
    $sql = 'UPDATE produit
            SET nom = :nom, prix = :prix, description = :description,
                note = :note, photo = :photo, categorie_id = :categorie_id
            WHERE id = :id';
    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([
        ':nom' => $donnees['nom'],
        ':prix' => $donnees['prix'],
        ':description' => $donnees['description'],
        ':note' => $donnees['note'],
        ':photo' => $donnees['photo'],
        ':categorie_id' => $donnees['categorie_id'],
        ':id' => (int) $id,
    ]);
    return $stmt->rowCount() >= 0;
}
