<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
require_once __DIR__ . '/../../includes/lib/products.php';

if (!tm_is_post()) {
    tm_redirect('../products.php');
}

tm_require_csrf();

$imageId = (int)($_POST['image_id'] ?? 0);
$productId = (int)($_POST['product_id'] ?? 0);
if ($imageId <= 0) {
    tm_flash('error', 'Image invalide.');
    tm_redirect('../products.php' . ($productId > 0 ? '?edit=' . $productId : ''));
}

$result = tm_product_image_set_primary($imageId);
$redirectProductId = (int)($result['product_id'] ?? $productId);
if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Impossible de définir l’image principale.');
} else {
    tm_flash('success', 'Image principale mise à jour.');
}
tm_redirect('../products.php' . ($redirectProductId > 0 ? '?edit=' . $redirectProductId : ''));
