    <div class="page-heading" id="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner-content">
                        <h2><?= e($categorie['nom']) ?></h2>
                        <span>Tous les produits de la catégorie <?= e($categorie['nom']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section" id="products">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading">
                        <h2><?= e($categorie['nom']) ?> Latest</h2>
                        <span>Check out all of our products.</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <?php if (!$produits): ?>
                    <div class="col-lg-12 text-center">
                        <p>Aucun produit dans cette catégorie pour le moment.</p>
                    </div>
                <?php endif; ?>
                <?php foreach ($produits as $p): ?>
                    <div class="col-lg-4">
                        <?php Flight::render('partials/carte_produit', ['p' => $p]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

