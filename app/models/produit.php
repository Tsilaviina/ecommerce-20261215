<?php
function produits_par_categorie($idCategorie) {
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}

function fiche_produit($id) {
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
