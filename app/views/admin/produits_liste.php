<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Produits</h2>
    <a class="btn btn-success" href="/admin/produits/ajout">Ajouter un produit</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="thead-light">
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= e($p['nom']) ?></td>
                <td>$<?= prix_fmt($p['prix']) ?></td>
                <td><?= e($p['categorie']) ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="/admin/produits/<?= (int) $p['id'] ?>/modifier">Modifier</a>
                    <form class="d-inline" method="post" action="/admin/produits/<?= (int) $p['id'] ?>/supprimer"
                          onsubmit="return confirm('Supprimer ce produit et ses photos ?');">
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$produits): ?>
            <tr><td colspan="5" class="text-center">Aucun produit.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
