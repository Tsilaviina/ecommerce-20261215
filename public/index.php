<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = []) {
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);
    if (!$categorie) { Flight::notFound(); return; }
    page('produits', [
        'titre' => $categorie['nom'],
        'categorie' => $categorie,
        'produits' => produits_par_categorie($id)
    ]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit]);
});

Flight::start();
