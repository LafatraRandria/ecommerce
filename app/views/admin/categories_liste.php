<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Catégories</h2>
    <a class="btn btn-success" href="/admin/categories/ajout">Ajouter une catégorie</a>
</div>

<?php if ($erreur): ?>
    <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead class="thead-light">
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Produits</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= (int) $c['id'] ?></td>
                <td><?= e($c['nom']) ?></td>
                <td><?= (int) $c['total'] ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="/admin/categories/<?= (int) $c['id'] ?>/modifier">Modifier</a>
                    <form class="d-inline" method="post" action="/admin/categories/<?= (int) $c['id'] ?>/supprimer"
                          onsubmit="return confirm('Supprimer cette catégorie ?');">
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$categories): ?>
            <tr><td colspan="4" class="text-center">Aucune catégorie.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
