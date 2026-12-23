<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function tm_post(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function tm_get(string $key, mixed $default = ''): mixed
{
    return $_GET[$key] ?? $default;
}

function tm_is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function tm_redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function tm_csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function tm_csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(tm_csrf_token()) . '">';
}

function tm_csrf_check(?string $token): bool
{
    $sessionToken = $_SESSION['_csrf'] ?? '';
    return is_string($token) && is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $token);
}

function tm_require_csrf(): void
{
    if (!tm_csrf_check($_POST['_csrf'] ?? null)) {
        http_response_code(419);
        exit('Jeton CSRF invalide.');
    }
}

function tm_flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

/** @return array{type:string,message:string}|null */
function tm_flash_get(): ?array
{
    $flash = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return is_array($flash) && isset($flash['type'], $flash['message']) ? $flash : null;
}

function tm_json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function tm_slugify(string $value): string
{
    $value = trim($value);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if (is_string($converted) && $converted !== '') {
            $value = $converted;
        }
    }
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');
    return $value !== '' ? $value : 'item';
}

function tm_format_datetime(?string $datetime): string
{
    if (!$datetime) return '-';
    $ts = strtotime($datetime);
    if ($ts === false) return $datetime;
    return date('d/m/Y H:i', $ts);
}

function tm_status_label(string $status): string
{
    return match ($status) {
        'new' => 'Nouveau',
        'contacted' => 'Contacté',
        'quoted' => 'Devis envoyé',
        'processing' => 'En cours',
        'shipped' => 'Expédié',
        'closed' => 'Clôturé',
        'cancelled' => 'Annulé',
        default => ucfirst($status),
    };
}

function tm_status_badge_class(string $status): string
{
    return match ($status) {
        'new' => 'badge-warning',
        'contacted' => 'badge-info',
        'quoted', 'processing' => 'badge-primary',
        'shipped', 'closed' => 'badge-success',
        'cancelled' => 'badge-danger',
        default => 'badge-muted',
    };
}

function tm_safe_filename(string $name): string
{
    $name = basename($name);
    $name = preg_replace('/[^A-Za-z0-9._-]+/', '-', $name) ?? 'file';
    $name = trim($name, '-_.');
    return $name !== '' ? $name : 'file';
}

function tm_ensure_dir(string $dir): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

/**
 * @param array{name?:string,tmp_name?:string,error?:int,size?:int} $file
 * @return array{ok:bool,path?:string,error?:string}
 */
function tm_upload_image(array $file, string $targetDir, string $prefix = 'img'): array
{
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'error' => 'Aucun fichier.'];
    }
    if ($error !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Erreur upload (code ' . $error . ').'];
    }

    $tmp = (string)($file['tmp_name'] ?? '');
    $size = (int)($file['size'] ?? 0);
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return ['ok' => false, 'error' => 'Fichier upload invalide.'];
    }
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image trop lourde (max 5 Mo).'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp) ?: '';
    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($extMap[$mime])) {
        return ['ok' => false, 'error' => 'Format non supporté (JPG, PNG, WEBP, GIF).'];
    }

    tm_ensure_dir($targetDir);
    $filename = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
    $dest = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmp, $dest)) {
        return ['ok' => false, 'error' => 'Impossible d\'enregistrer le fichier.'];
    }

    return ['ok' => true, 'path' => $filename];
}

function tm_public_image_url(?string $path, string $fallback = 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=900&h=700&fit=crop&auto=format&q=80'): string
{
    $path = trim((string)$path);
    if ($path === '') return $fallback;
    if (preg_match('#^https?://#i', $path)) return $path;
    return $path;
}

function tm_delete_local_file(?string $relativePath): void
{
    $relativePath = trim((string)$relativePath);
    if ($relativePath === '' || preg_match('#^https?://#i', $relativePath)) return;
    $base = realpath(__DIR__ . '/../../');
    if (!$base) return;
    $full = realpath($base . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath));
    if ($full && str_starts_with($full, $base) && is_file($full)) {
        @unlink($full);
    }
}

function tm_order_number(): string
{
    return 'TM-' . date('Ymd-His') . '-' . random_int(100, 999);
}
