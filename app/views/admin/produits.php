<div class="page-heading"><div class="container"><div class="row"><div class="col-lg-12"><div class="inner-content"><h2>Gestion des produits</h2><span>Administration de la boutique</span></div></div></div></div></div>
<section class="section admin-section"><div class="container">
    <?php if (($_GET['message'] ?? '') === 'ajoute'): ?><div class="alert alert-success">Le produit a été ajouté.</div><?php elseif (($_GET['message'] ?? '') === 'modifie'): ?><div class="alert alert-success">Le produit a été modifié.</div><?php endif; ?>
    <div class="admin-toolbar"><div><h3>Liste des produits</h3><p>Consultez et gérez les produits de la boutique.</p></div><a class="admin-btn" href="/admin/produit/ajouter"><i class="fa fa-plus"></i> Ajouter un produit</a></div>
    <div class="admin-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Actions</th></tr></thead><tbody>
    <?php if (!empty($produits)): foreach ($produits as $produit): ?>
        <tr><td><a href="/produit/<?= (int) $produit['id'] ?>"><?= htmlspecialchars($produit['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></a></td><td><?= htmlspecialchars($produit['categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= number_format((float)($produit['prix'] ?? 0), 0, ',', ' ') ?> Ar</td><td><a class="admin-link" href="/admin/produit/modifier/<?= (int)$produit['id'] ?>">Modifier</a></td></tr>
    <?php endforeach; else: ?>
        <tr><td colspan="4" class="admin-empty"><i class="fa fa-inbox"></i><strong>Aucun produit à afficher</strong><span>La liste sera remplie lorsque les produits seront enregistrés.</span></td></tr>
    <?php endif; ?>
    </tbody></table></div></div>
</div></section>
