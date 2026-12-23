<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
require_once __DIR__ . '/../../includes/lib/categories.php';

if (!tm_is_post()) {
    tm_redirect('../categories.php');
}

tm_require_csrf();

$id = (int)($_POST['id'] ?? 0);
$payload = [
    'id' => $id > 0 ? $id : null,
    'name' => trim((string)($_POST['name'] ?? '')),
    'description' => trim((string)($_POST['description'] ?? '')),
    'is_active' => isset($_POST['is_active']) ? 1 : 0,
];

$image = $_FILES['image'] ?? null;
$result = tm_category_save($payload, is_array($image) ? $image : null);

if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Enregistrement impossible.');
    tm_redirect('../categories.php' . ($id > 0 ? '?edit=' . $id : ''));
}

tm_flash('success', $id > 0 ? 'CatÃ©gorie mise Ã  jour.' : 'CatÃ©gorie crÃ©Ã©e.');
tm_redirect('../categories.php');

