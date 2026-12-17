<?php
// public/index.php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';

use App\Models\Categorie;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page(string $vue, array $donnees = [])
{
    $modeleCategorie = new Categorie(Flight::db());
    $categories = $modeleCategorie->liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

Flight::route('/', function () {
    $modeleCategorie = new Categorie(Flight::db());
    $categories = $modeleCategorie->liste_categories();

    page('home', ['titre' => 'Accueil', 'categories' => $categories ]);
});

Flight::start();