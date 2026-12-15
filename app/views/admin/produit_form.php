<h2 class="mb-3"><?= e($titre_page) ?></h2>

<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= e($produit['nom']) ?>">
    </div>

    <div class="form-group">
        <label for="prix">Prix</label>
        <input type="text" class="form-control" id="prix" name="prix" value="<?= e($produit['prix']) ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4"><?= e($produit['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label for="note">Note</label>
        <select class="form-control" id="note" name="note">
            <?php for ($n = 1; $n <= 5; $n++): ?>
                <option value="<?= $n ?>" <?= (int) $produit['note'] === $n ? 'selected' : '' ?>><?= $n ?></option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="categorie_id">Catégorie</label>
        <select class="form-control" id="categorie_id" name="categorie_id">
            <option value="0">-- Choisir --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $produit['categorie_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                    <?= e($c['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($photos): ?>
        <div class="form-group">
            <label>Photos actuelles (cocher pour supprimer)</label>
            <div class="row">
                <?php foreach ($photos as $ph): ?>
                    <div class="col-6 col-md-3 mb-2">
                        <img src="<?= e(photo_url($ph['fichier'])) ?>" class="img-thumbnail mb-1" alt="">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="ph<?= (int) $ph['id'] ?>"
                                   name="suppr_photos[]" value="<?= (int) $ph['id'] ?>">
                            <label class="form-check-label" for="ph<?= (int) $ph['id'] ?>">Supprimer</label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="photos">Photos (2 au minimum au total)</label>
        <input type="file" class="form-control-file" id="photos" name="photos[]" multiple accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a class="btn btn-secondary" href="/admin/produits">Annuler</a>
</form>
