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
$payload = [
    'id' => $id > 0 ? $id : null,
    'name' => trim((string)($_POST['name'] ?? '')),
    'is_active' => isset($_POST['is_active']) ? 1 : 0,
];

$logo = $_FILES['logo'] ?? null;
$result = tm_brand_save($payload, is_array($logo) ? $logo : null);

if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Enregistrement impossible.');
    tm_redirect('../brands.php' . ($id > 0 ? '?edit=' . $id : ''));
}

tm_flash('success', $id > 0 ? 'Marque mise à jour.' : 'Marque créée.');
tm_redirect('../brands.php');
