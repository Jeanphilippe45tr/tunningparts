<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
require_once __DIR__ . '/../../includes/lib/orders.php';

if (!tm_is_post()) {
    tm_redirect('../orders.php');
}

tm_require_csrf();

$id = (int)($_POST['id'] ?? 0);
$status = trim((string)($_POST['status'] ?? 'new'));
$note = trim((string)($_POST['admin_note'] ?? ''));

if ($id <= 0) {
    tm_flash('error', 'Commande invalide.');
    tm_redirect('../orders.php');
}

$allowed = array_keys(tm_order_status_options());
if (!in_array($status, $allowed, true)) {
    tm_flash('error', 'Statut invalide.');
    tm_redirect('../order_view.php?id=' . $id);
}

$ok = tm_update_order_status($id, $status, $note !== '' ? $note : null);
if (!$ok) {
    tm_flash('error', 'Impossible de mettre à jour la commande (vérifiez la base de données).');
    tm_redirect('../order_view.php?id=' . $id);
}

tm_flash('success', 'Commande mise à jour.');
tm_redirect('../order_view.php?id=' . $id);
