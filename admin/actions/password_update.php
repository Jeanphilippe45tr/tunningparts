<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();

if (!tm_is_post()) {
    tm_redirect('../profile.php');
}

tm_require_csrf();

$currentPassword = (string)($_POST['current_password'] ?? '');
$newPassword = (string)($_POST['new_password'] ?? '');
$confirmPassword = (string)($_POST['confirm_password'] ?? '');

if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    tm_flash('error', 'Veuillez remplir tous les champs.');
    tm_redirect('../profile.php');
}
if ($newPassword !== $confirmPassword) {
    tm_flash('error', 'La confirmation du mot de passe ne correspond pas.');
    tm_redirect('../profile.php');
}

$admin = tm_admin_current_user();
$adminId = (int)($admin['id'] ?? 0);
if ($adminId <= 0) {
    tm_flash('error', 'Session admin invalide. Veuillez vous reconnecter.');
    tm_redirect('../login.php');
}

$result = tm_admin_update_password($adminId, $currentPassword, $newPassword);
if (!$result['ok']) {
    tm_flash('error', $result['error'] ?? 'Mise à jour impossible.');
    tm_redirect('../profile.php');
}

tm_flash('success', 'Mot de passe mis à jour avec succès.');
tm_redirect('../profile.php');
