<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

if (tm_is_post()) {
    if (tm_verify_csrf($_POST['_csrf'] ?? null)) {
        tm_admin_logout();
    }
}

tm_flash('success', 'Vous êtes déconnecté.');
tm_redirect('../login.php');
