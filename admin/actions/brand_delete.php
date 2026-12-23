<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
require_once __DIR__ . '/../../includes/lib/brands.php';

if (!tm_is_post()) {
    tm_redirect('../brands.php');
}

tm_require_csrf();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    tm_flash('error', 'Marque invalide.');
    tm_redirect('../brands.php');
}

$result = tm_brand_delete($id);
if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Suppression impossible.');
    tm_redirect('../brands.php');
}

tm_flash('success', 'Marque supprimée.');
tm_redirect('../brands.php');
