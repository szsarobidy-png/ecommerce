<?php
$edition = ($mode ?? 'ajout') === 'edition';
$source = $valeurs ?? ($produit ?? []);
$nom = $source['nom'] ?? '';
$prix = $source['prix'] ?? '';
$description = $source['description'] ?? '';
$note = $source['note'] ?? '';
$categorieId = $source['categorie_id'] ?? '';
?>
<div class="page-heading"><div class="container"><div class="row"><div class="col-lg-12"><div class="inner-content"><h2><?= $edition ? 'Modifier un produit' : 'Ajouter un produit' ?></h2><span>Administration de la boutique</span></div></div></div></div></div>
<section class="section admin-section"><div class="container">
    <div class="admin-toolbar"><div><h3><?= $edition ? 'Informations du produit' : 'Nouveau produit' ?></h3><p>Remplissez les informations ci-dessous.</p></div><a class="admin-back" href="/admin/produits"><i class="fa fa-arrow-left"></i> Retour à la liste</a></div>
    <?php if (!empty($erreurs)): ?><div class="alert alert-danger"><strong>Veuillez corriger les erreurs :</strong><ul><?php foreach ($erreurs as $erreur): ?><li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="admin-card admin-form" method="post" action="<?= $edition ? '/admin/produit/modifier/' . (int) $produit['id'] : '/admin/produit/ajouter' ?>" enctype="multipart/form-data">
        <div class="admin-form-grid">
            <div class="admin-field"><label for="nom">Nom du produit *</label><input id="nom" name="nom" type="text" value="<?= htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="admin-field"><label for="prix">Prix (Ar) *</label><input id="prix" name="prix" type="number" min="0" step="0.01" value="<?= htmlspecialchars((string) $prix, ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="admin-field"><label for="categorie_id">Catégorie *</label><select id="categorie_id" name="categorie_id" required><option value="">Choisir une catégorie</option><?php foreach (($categories ?? []) as $cat): ?><option value="<?= (int) $cat['id'] ?>" <?= (string) $categorieId === (string) $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="admin-field"><label for="note">Note (1 à 5)</label><input id="note" name="note" type="number" min="1" max="5" step="1" value="<?= htmlspecialchars((string) $note, ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="admin-field"><label for="photo">Photo principale</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG, PNG, WEBP ou GIF — 5 Mo maximum.</small>
                <?php if ($edition && !empty($produit['photo'])): ?><small>Une photo est déjà enregistrée. Choisissez-en une nouvelle pour la remplacer.</small><?php endif; ?>
            </div>
            <div class="admin-field admin-field-full"><label for="description">Description</label><textarea id="description" name="description" rows="6"><?= htmlspecialchars((string) $description, ENT_QUOTES, 'UTF-8') ?></textarea></div>
        </div>
        <div class="admin-form-actions"><a class="admin-cancel" href="/admin/produits">Annuler</a><button class="admin-btn" type="submit"><?= $edition ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button></div>
    </form>
</div></section>
