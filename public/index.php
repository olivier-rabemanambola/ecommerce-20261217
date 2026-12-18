<?php
// public/index.php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';


use App\Models\Categorie;
use App\Models\Produit;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page(string $vue, array $donnees = [])
{
    $modeleCategorie = new Categorie(Flight::db());
    $categories = $modeleCategorie->liste_categories();

    $donnees += ['titre' => 'Hexashop', 'categories' => $categories];

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

Flight::route('/produits', function () {
    $modelProduit = new Produit(Flight::db());
    page('produits', ['produits' => $modelProduit->tous_les_produits(), 'active' => null]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $modelProduit = new Produit(Flight::db());

    $produits = $modelProduit->produits_par_categorie($id);
    page('produits', ['produits' => $produits, 'active' => (int) $id]);
}); 

Flight::route('/', function () {
    $modeleCategorie = new Categorie(Flight::db());
    $modelProduit = new Produit(Flight::db());
    $categories = $modeleCategorie->liste_categories();

    $nouveautes = [];
    foreach ($categories as $categorie) {
        $nouveautes[$categorie['id']] = $modelProduit->derniers_produits($categorie['id'], 3);
    }

    page('home', ['titre' => 'Accueil', 'categories' => $categories, 'nouveautes' => $nouveautes]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $modelProduit = new Produit(Flight::db());

    $produit = $modelProduit->fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }

    $autres = $modelProduit->produits_similaires($id, $produit['categorie_id'], 3);

    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit, 'autres' => $autres]);
});

Flight::start();