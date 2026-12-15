<?php

class Vue
{
    public static function page($vue, $donnees = [])
    {
        Flight::render('partials/header', $donnees, 'header');

        Flight::render('partials/footer', $donnees, 'footer');

        Flight::render($vue, $donnees, 'contenu');

        Flight::render('layout', $donnees);
    }
}