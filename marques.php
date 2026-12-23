<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/data/brands-data.php';

$activePage = 'Marques';
$pageTitle = $siteName . " | Marques compatibles poids lourds";
$pageDescription = "DÃ©couvrez les marques supportÃ©es par T&M Tunning Parts : Scania, Volvo, Mercedes-Benz, MAN, DAF, Renault Trucks, Iveco. Devis rapide via WhatsApp.";
$pageCss = ['assets/css/pages/marques.css'];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/marques/hero.php';
require __DIR__ . '/includes/marques/grid.php';
require __DIR__ . '/includes/marques/cta.php';
require __DIR__ . '/includes/footer.php';

