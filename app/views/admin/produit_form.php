<?php
$edition = ($mode ?? 'ajout') === 'edition';
$nom = $produit['nom'] ?? '';
$prix = $produit['prix'] ?? '';
$description = $produit['description'] ?? '';
$categorieId = $produit['categorie_id'] ?? '';
?>
<div class="page-heading"><div class="container"><div class="row"><div class="col-lg-12"><div class="inner-content"><h2><?= $edition ? 'Modifier un produit' : 'Ajouter un produit' ?></h2><span>Administration de la boutique</span></div></div></div></div></div>
<section class="section admin-section"><div class="container">
    <div class="admin-toolbar"><div><h3><?= $edition ? 'Informations du produit' : 'Nouveau produit' ?></h3><p>Remplissez les informations ci-dessous.</p></div><a class="admin-back" href="/admin/produits"><i class="fa fa-arrow-left"></i> Retour à la liste</a></div>
    <form class="admin-card admin-form" method="post" action="#" enctype="multipart/form-data">
        <div class="admin-form-grid">
            <div class="admin-field"><label for="nom">Nom du produit *</label><input id="nom" name="nom" type="text" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex. Veste classique" required></div>
            <div class="admin-field"><label for="prix">Prix (Ar) *</label><input id="prix" name="prix" type="number" min="0" step="1" value="<?= htmlspecialchars((string)$prix, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex. 75000" required></div>
            <div class="admin-field"><label for="categorie_id">Catégorie *</label><select id="categorie_id" name="categorie_id" required><option value="">Choisir une catégorie</option><?php foreach (($categories ?? []) as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (string)$categorieId === (string)$cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="admin-field"><label for="image">Photo principale</label><input id="image" name="image" type="file" accept="image/*"><small>Formats image usuels.</small></div>
            <div class="admin-field admin-field-full"><label for="description">Description</label><textarea id="description" name="description" rows="6" placeholder="Décrivez le produit..."><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea></div>
        </div>
        <div class="admin-form-actions"><a class="admin-cancel" href="/admin/produits">Annuler</a><button class="admin-btn" type="submit"><?= $edition ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button></div>
    </form>
</div></section>
