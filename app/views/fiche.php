    <div class="page-heading" id="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner-content">
                        <h2><?= e($produit['nom']) ?></h2>
                        <span><?= e($produit['categorie']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Main Banner Area End ***** -->

    <!-- ***** Product Area Starts ***** -->
    <section class="section" id="product">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="left-images">
                        <?php foreach ($photos as $photo): ?>
                            <img src="<?= e(photo_url($photo['fichier'])) ?>" alt="<?= e($produit['nom']) ?>">
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="right-content">
                        <h4><?= e($produit['nom']) ?></h4>
                        <span class="price">$<?= prix_fmt($produit['prix']) ?></span>
                        <ul class="stars">
                            <?= etoiles($produit['note']) ?>
                        </ul>
                        <span><?= nl2br(e($produit['description'])) ?></span>
                        <div class="quantity-content">
                            <div class="left-content">
                                <h6>No. of Orders</h6>
                            </div>
                            <div class="right-content">
                                <div class="quantity buttons_added">
                                    <input type="button" value="-" class="minus"><input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode=""><input type="button" value="+" class="plus">
                                </div>
                            </div>
                        </div>
                        <div class="total">
                            <h4>Total: $<span id="total"><?= prix_fmt($produit['prix']) ?></span></h4>
                            <div class="main-border-button"><a href="#">Add To Cart</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Product Area Ends ***** -->

    <script>
        // Le total = prix x quantité (quantity.js gère déjà les boutons + et -).
        // On attend la fin du chargement : jQuery est chargé après le contenu dans le layout.
        window.addEventListener('load', function () {
            var prix = <?= json_encode((float) $produit['prix']) ?>;
            function majTotal() {
                var qte = parseInt($('.qty').val(), 10);
                if (isNaN(qte) || qte < 1) { qte = 1; }
                $('#total').text((prix * qte).toFixed(2));
            }
            $('.qty').on('change input', majTotal);
        });
    </script>
