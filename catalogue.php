<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/data/catalogue-data.php';

$activePage = 'Catalogue';
$pageTitle = $siteName . " | Catalogue pièces poids lourds";
$pageDescription = "Catalogue de pièces détachées poids lourds pour Scania, Volvo, Mercedes, MAN, DAF, Renault Trucks et plus. Demande de devis rapide via WhatsApp.";
$pageCss = ['assets/css/catalogue-cards.css', 'assets/css/pages/catalogue.css'];
$pageScripts = ['assets/js/catalogue.js'];

$selectedBrand = isset($_GET['brand']) ? trim((string)$_GET['brand']) : '';
$selectedCategory = isset($_GET['category']) ? trim((string)$_GET['category']) : '';
$searchQuery = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

$filteredProducts = array_values(array_filter($catalogProducts, function ($p) use ($selectedBrand, $selectedCategory, $searchQuery) {
    $brandOk = $selectedBrand === '' || (strtolower((string)($p['brand'] ?? '')) === strtolower($selectedBrand));
    $categoryOk = $selectedCategory === '' || (($p['category_slug'] ?? '') === $selectedCategory);
    $q = strtolower($searchQuery);
    $hay = strtolower(($p['name'] ?? '') . ' ' . ($p['brand'] ?? '') . ' ' . ($p['category'] ?? '') . ' ' . ($p['ref'] ?? ''));
    $searchOk = $q === '' || strpos($hay, $q) !== false;
    return $brandOk && $categoryOk && $searchOk;
}));

$totalProducts = count($filteredProducts);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/catalogue/hero.php';
require __DIR__ . '/includes/catalogue/filters.php';
require __DIR__ . '/includes/catalogue/grid.php';
require __DIR__ . '/includes/catalogue/cta.php';
require __DIR__ . '/includes/footer.php';
