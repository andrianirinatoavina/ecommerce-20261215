<?php

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion à la base SQLite
Flight::register('db', 'PDO', [
    'sqlite:' . __DIR__ . '/../data/shop.db'
], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Chargement de la classe Vue
require __DIR__ . '/../app/Utils/Vue.php';

// Route d'accueil
Flight::route('/', function () {
    Vue::page('home', ['titre' => 'Accueil']);
});

Flight::start();