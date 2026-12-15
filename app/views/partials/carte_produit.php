<?php // un produit (bloc .item du template) : $p = ligne de la table produit
$lien = '/produit/' . (int) $p['id'];
?>
<div class="item">
    <div class="thumb">
        <div class="hover-content">
            <ul>
                <li><a href="<?= $lien ?>"><i class="fa fa-eye"></i></a></li>
                <li><a href="<?= $lien ?>"><i class="fa fa-star"></i></a></li>
                <li><a href="<?= $lien ?>"><i class="fa fa-shopping-cart"></i></a></li>
            </ul>
        </div>
        <a href="<?= $lien ?>"><img src="<?= e(photo_url($p['photo'])) ?>" alt="<?= e($p['nom']) ?>"></a>
    </div>
    <div class="down-content">
        <h4><?= e($p['nom']) ?></h4>
        <span>$<?= prix_fmt($p['prix']) ?></span>
        <ul class="stars">
            <?= etoiles($p['note']) ?>
        </ul>
    </div>
</div>
