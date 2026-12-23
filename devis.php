<?php
require_once __DIR__ . '/config/site.php';

$activePage = 'Devis';
$pageTitle = $siteName . " | Demander un devis";
$pageDescription = "Demandez un devis rapide pour vos pièces détachées poids lourds. Réponse via WhatsApp, expédition dans toute l'Europe.";
$pageCss = ['assets/css/pages/devis.css'];
$pageScripts = ['assets/js/devis.js'];

$prefillPart = isset($_GET['piece']) ? trim((string)$_GET['piece']) : '';
$prefillBrand = isset($_GET['brand']) ? trim((string)$_GET['brand']) : '';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/devis/hero.php';
require __DIR__ . '/includes/devis/form.php';
require __DIR__ . '/includes/devis/trust.php';
require __DIR__ . '/includes/footer.php';
