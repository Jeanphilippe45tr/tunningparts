<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
require_once __DIR__ . '/../../includes/lib/products.php';

if (!tm_is_post()) {
    tm_redirect('../products.php');
}

tm_require_csrf();

$id = (int)($_POST['id'] ?? 0);
$payload = [
    'id' => $id > 0 ? $id : null,
    'name' => trim((string)($_POST['name'] ?? '')),
    'category_id' => (int)($_POST['category_id'] ?? 0),
    'brand_id' => (int)($_POST['brand_id'] ?? 0),
    'brand_name' => trim((string)($_POST['brand_name'] ?? '')),
    'reference' => trim((string)($_POST['reference'] ?? '')),
    'short_description' => trim((string)($_POST['short_description'] ?? '')),
    'description' => trim((string)($_POST['description'] ?? '')),
    'stock_status' => trim((string)($_POST['stock_status'] ?? 'in_stock')),
    'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
    'is_active' => isset($_POST['is_active']) ? 1 : 0,
];

$images = $_FILES['images'] ?? null;
$result = tm_product_save($payload, is_array($images) ? $images : null);

if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Enregistrement impossible.');
    $redirId = $id > 0 ? $id : (int)($result['id'] ?? 0);
    tm_redirect('../products.php' . ($redirId > 0 ? '?edit=' . $redirId : ''));
}

$savedId = (int)($result['id'] ?? $id);
tm_flash('success', $id > 0 ? 'Produit mis à jour.' : 'Produit créé.');
tm_redirect('../products.php?edit=' . $savedId);
