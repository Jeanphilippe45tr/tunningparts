<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function tm_admin_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'admin_users');
    } catch (Throwable $e) {
        return false;
    }
}

function tm_find_admin_by_username(string $username): ?array
{
    $pdo = db();
    if (!$pdo || !tm_admin_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_find_admin_by_id(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_admin_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_admin_login(string $username, string $password): bool
{
    $admin = tm_find_admin_by_username(trim($username));
    if (!$admin) return false;
    $hash = (string)($admin['password_hash'] ?? '');
    if ($hash === '' || !password_verify($password, $hash)) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_username'] = (string)$admin['username'];
    $_SESSION['admin_logged_in_at'] = time();
    return true;
}

function tm_admin_logout(): void
{
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_logged_in_at']);
    session_regenerate_id(true);
}

function tm_current_admin(): ?array
{
    $id = $_SESSION['admin_id'] ?? null;
    if (!is_int($id) && !(is_string($id) && ctype_digit($id))) {
        return null;
    }
    return tm_find_admin_by_id((int)$id);
}

function tm_admin_current_user(): ?array
{
    return tm_current_admin();
}

function tm_is_admin_logged_in(): bool
{
    return tm_current_admin() !== null;
}

function tm_admin_require_login(): void
{
    if (!tm_is_admin_logged_in()) {
        tm_flash('error', 'Veuillez vous connecter.');
        $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $loginUrl = (strpos($script, '/admin/actions/') !== false) ? '../login.php' : 'login.php';
        tm_redirect($loginUrl);
    }
}

function tm_admin_update_password(int $adminId, string $currentPassword, string $newPassword): array
{
    $admin = tm_find_admin_by_id($adminId);
    if (!$admin) {
        return ['ok' => false, 'error' => 'Utilisateur introuvable.'];
    }
    if (!password_verify($currentPassword, (string)$admin['password_hash'])) {
        return ['ok' => false, 'error' => 'Mot de passe actuel incorrect.'];
    }
    if (strlen($newPassword) < 8) {
        return ['ok' => false, 'error' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.'];
    }

    $pdo = db();
    if (!$pdo) return ['ok' => false, 'error' => 'Base de données indisponible.'];

    $stmt = $pdo->prepare('UPDATE admin_users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
    $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $adminId]);
    return ['ok' => true];
}
