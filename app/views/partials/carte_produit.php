<?php // Un produit dans une liste (bloc .item du template) ?>
<div class="col-lg-4">
    <div class="item">
        <div class="thumb">
            <div class="hover-content">
                <ul>
                    <li><a href="/produit/<?= $p['id'] ?>"><i class="fa fa-eye"></i></a></li>
                    <li><a href="/produit/<?= $p['id'] ?>"><i class="fa fa-star"></i></a></li>
                    <li><a href="/produit/<?= $p['id'] ?>"><i class="fa fa-shopping-cart"></i></a></li>
                </ul>
            </div>
            <a href="/produit/<?= $p['id'] ?>"><img src="<?= e(url_photo($p['photo'])) ?>" alt="<?= e($p['nom']) ?>"></a>
        </div>
        <div class="down-content">
            <h4><?= e($p['nom']) ?></h4>
            <span><?= format_prix($p['prix']) ?></span>
            <ul class="stars">
                <?= etoiles($p['note']) ?>
            </ul>
        </div>
    </div>
</div>
