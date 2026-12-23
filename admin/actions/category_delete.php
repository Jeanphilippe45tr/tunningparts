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
if ($id <= 0) {
    tm_flash('error', 'CatÃ©gorie invalide.');
    tm_redirect('../categories.php');
}

$result = tm_category_delete($id);
if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Suppression impossible.');
    tm_redirect('../categories.php');
}

tm_flash('success', 'CatÃ©gorie supprimÃ©e.');
tm_redirect('../categories.php');

