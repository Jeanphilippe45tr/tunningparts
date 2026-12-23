<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/data/catalogue-data.php';

$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
$ref = isset($_GET['ref']) ? trim((string)$_GET['ref']) : '';

$product = null;
if ($slug !== '') {
    $product = tm_find_product_by_slug($catalogProducts, $slug);
}
if (!$product && $ref !== '') {
    $product = tm_find_product_by_ref($catalogProducts, $ref);
}

$activePage = 'Catalogue';
$pageCss = ['assets/css/catalogue-cards.css', 'assets/css/pages/produit.css'];
$pageScripts = ['assets/js/produit.js'];

if ($product) {
    $pageTitle = $siteName . " | " . $product['name'];
    $pageDescription = ($product['short_description'] ?? "Pièce détachée poids lourd") . " - " . ($product['brand'] ?? '') . ". Demande de devis via WhatsApp, expédition Europe.";
} else {
    $pageTitle = $siteName . " | Produit introuvable";
    $pageDescription = "La pièce demandée est introuvable. Contactez T&M Tunning Parts sur WhatsApp pour une recherche personnalisée.";
}

$relatedProducts = [];
if ($product) {
    foreach ($catalogProducts as $p) {
        if (($p['slug'] ?? '') === ($product['slug'] ?? '')) continue;
        $sameCategory = ($p['category_slug'] ?? '') !== '' && ($p['category_slug'] ?? '') === ($product['category_slug'] ?? '');
        $sameBrand = ($p['brand'] ?? '') !== '' && ($p['brand'] ?? '') === ($product['brand'] ?? '');
        if ($sameCategory || $sameBrand) {
            $relatedProducts[] = $p;
        }
    }
    usort($relatedProducts, function ($a, $b) use ($product) {
        $scoreA = (($a['category_slug'] ?? '') === ($product['category_slug'] ?? '') ? 2 : 0) + (($a['brand'] ?? '') === ($product['brand'] ?? '') ? 1 : 0);
        $scoreB = (($b['category_slug'] ?? '') === ($product['category_slug'] ?? '') ? 2 : 0) + (($b['brand'] ?? '') === ($product['brand'] ?? '') ? 1 : 0);
        return $scoreB <=> $scoreA;
    });
    $relatedProducts = array_slice($relatedProducts, 0, 4);
}

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

if ($product) {
    require __DIR__ . '/includes/produit/hero.php';
    require __DIR__ . '/includes/produit/detail.php';
    require __DIR__ . '/includes/produit/related.php';
    require __DIR__ . '/includes/produit/cta.php';
} else {
    require __DIR__ . '/includes/produit/not-found.php';
}

require __DIR__ . '/includes/footer.php';
