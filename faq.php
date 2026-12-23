<?php
require_once __DIR__ . '/config/site.php';

$activePage = 'FAQ';
$pageTitle = $siteName . " | Livraison & FAQ";
$pageDescription = "Questions fréquentes sur les commandes, la compatibilité des pièces poids lourds, les devis et l'expédition dans toute l'Europe. T&M Tunning Parts.";
$pageCss = ['assets/css/pages/faq.css'];
$pageScripts = ['assets/js/faq.js'];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/faq/hero.php';
require __DIR__ . '/includes/faq/delivery.php';
require __DIR__ . '/includes/faq/faq-list.php';
require __DIR__ . '/includes/faq/cta.php';
require __DIR__ . '/includes/footer.php';
