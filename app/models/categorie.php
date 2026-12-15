<?php
function liste_categories() {
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function categorie_par_id($id) {
    $st = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
