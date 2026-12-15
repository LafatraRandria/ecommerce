<?php $url = Flight::request()->url; ?>
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <a href="/" class="logo">
                            <img src="/assets/images/logo.png">
                        </a>
                        <ul class="nav">
                            <li><a href="/" class="<?= $url === '/' ? 'active' : '' ?>">Home</a></li>
                            <?php foreach ($categories as $cat): ?>
                                <?php $lien = '/categorie/' . (int) $cat['id']; ?>
                                <li><a href="<?= $lien ?>" class="<?= $url === $lien ? 'active' : '' ?>"><?= e($cat['nom']) ?></a></li>
                            <?php endforeach; ?>
                            <li><a href="/admin/produits">Admin</a></li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                            </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>
