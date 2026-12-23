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
if ($id <= 0) {
    tm_flash('error', 'Produit invalide.');
    tm_redirect('../products.php');
}

$result = tm_product_delete($id);
if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Suppression impossible.');
    tm_redirect('../products.php');
}

tm_flash('success', 'Produit supprimé.');
tm_redirect('../products.php');
