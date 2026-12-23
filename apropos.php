<?php
require_once __DIR__ . '/config/site.php';

$activePage = 'Pourquoi nous';
$pageTitle = $siteName . " | Pourquoi nous choisir";
$pageDescription = "Découvrez T&M Tunning Parts : spécialiste des pièces détachées poids lourds multi-marques. Qualité, réactivité, conseils et expédition dans toute l'Europe.";
$pageCss = ['assets/css/pages/apropos.css'];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/apropos/hero.php';
require __DIR__ . '/includes/apropos/intro.php';
require __DIR__ . '/includes/apropos/values.php';
require __DIR__ . '/includes/apropos/europe.php';
require __DIR__ . '/includes/apropos/cta.php';
require __DIR__ . '/includes/footer.php';
