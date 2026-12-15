<?php
$nom = $produit['nom'] ?? '';
$prix = $produit['prix'] ?? 0;
$description = $produit['description'] ?? '';
$photo = $produit['photo'] ?? '';
$image = $photo !== '' ? $photo : '/assets/images/single-product-01.jpg';
$note = $produit['note'] ?? null;
?>
<div class="page-heading" id="top"><div class="container"><div class="row"><div class="col-lg-12"><div class="inner-content"><h2><?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></h2><span>Détails du produit</span></div></div></div></div></div>
<section class="section" id="product"><div class="container"><div class="row align-items-center">
    <div class="col-lg-7"><div class="left-images"><img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>" /></div></div>
    <div class="col-lg-5"><div class="right-content">
        <h4><?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></h4>
        <span class="price"><?= number_format((float) $prix, 0, ',', ' ') ?> Ar</span>
        <?php if ($note !== null && $note !== ''): ?><p>Note : <?= (int) $note ?>/5</p><?php endif; ?>
        <?php if (!empty($produit['categorie_nom'])): ?><p>Catégorie : <?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
        <div class="main-border-button"><a href="/categorie/<?= (int) ($produit['categorie_id'] ?? 1) ?>">Retour aux produits</a></div>
    </div></div>
</div></div></section>
