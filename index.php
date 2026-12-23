<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/data/catalogue-data.php';

$activePage = 'Accueil';
$pageTitle = $siteName . " | Pièces détachées poids lourds - Europe";
$pageDescription = "T&M Tunning Parts - Pièces détachées poids lourds pour Scania, Volvo, Mercedes, MAN, DAF, Renault Trucks. Expédition rapide dans toute l'Europe. Commande facile via WhatsApp.";
$pageCss = ['assets/css/catalogue-cards.css', 'assets/css/pages/home.css'];

// Home uses shared catalogue data (easy to edit in one place)
$categories = $catalogCategories;
$featuredProducts = array_slice($catalogProducts, 0, 4);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/home/hero.php';
require __DIR__ . '/includes/home/brands-strip.php';
require __DIR__ . '/includes/home/categories.php';
require __DIR__ . '/includes/home/featured-products.php';
require __DIR__ . '/includes/home/advantages.php';
require __DIR__ . '/includes/home/steps.php';
require __DIR__ . '/includes/home/contact.php';
require __DIR__ . '/includes/footer.php';
