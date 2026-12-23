<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function tm_brands_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'brands');
    } catch (Throwable $e) {
        return false;
    }
}

function tm_brand_get(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_brands_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT * FROM brands WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_brand_slug_exists(string $slug, ?int $ignoreId = null): bool
{
    $pdo = db();
    if (!$pdo || !tm_brands_table_ready($pdo)) return false;
    if ($ignoreId !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM brands WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $ignoreId]);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM brands WHERE slug = ?');
        $stmt->execute([$slug]);
    }
    return (int)$stmt->fetchColumn() > 0;
}

function tm_brand_make_unique_slug(string $name, ?int $ignoreId = null): string
{
    $base = tm_slugify($name);
    $slug = $base;
    $i = 2;
    while (tm_brand_slug_exists($slug, $ignoreId)) {
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

/** @return array<int,array<string,mixed>> */
function tm_brands_all(bool $onlyActive = false): array
{
    $pdo = db();
    if (!$pdo || !tm_brands_table_ready($pdo)) return [];
    $sql = 'SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) AS products_count FROM brands b';
    if ($onlyActive) $sql .= ' WHERE b.is_active = 1';
    $sql .= ' ORDER BY b.name ASC, b.id DESC';
    return $pdo->query($sql)->fetchAll() ?: [];
}

/**
 * @param array<string,mixed> $input
 * @param array{name?:string,tmp_name?:string,error?:int,size?:int}|null $logoFile
 * @return array{ok:bool,error?:string,id?:int}
 */
function tm_brand_save(array $input, ?array $logoFile = null): array
{
    $pdo = db();
    if (!$pdo || !tm_brands_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table brands indisponible.'];
    }

    $id = isset($input['id']) && (string)$input['id'] !== '' ? (int)$input['id'] : null;
    $name = trim((string)($input['name'] ?? ''));
    $isActive = !empty($input['is_active']) ? 1 : 0;

    if ($name === '') {
        return ['ok' => false, 'error' => 'Le nom de la marque est obligatoire.'];
    }

    $slug = tm_brand_make_unique_slug($name, $id);
    $existing = $id ? tm_brand_get($id) : null;
    if ($id && !$existing) {
        return ['ok' => false, 'error' => 'Marque introuvable.'];
    }

    $logoPath = $existing['logo_path'] ?? null;
    if ($logoFile && (int)($logoFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = tm_upload_image($logoFile, dirname(__DIR__, 2) . '/uploads/brands', 'brand');
        if (!$upload['ok']) {
            return ['ok' => false, 'error' => $upload['error'] ?? 'Upload image impossible.'];
        }
        $newPath = 'uploads/brands/' . ($upload['path'] ?? '');
        if (!empty($logoPath)) {
            tm_delete_local_file((string)$logoPath);
        }
        $logoPath = $newPath;
    }

    if ($id) {
        $stmt = $pdo->prepare('UPDATE brands SET name = ?, slug = ?, logo_path = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$name, $slug, $logoPath, $isActive, $id]);
        return ['ok' => true, 'id' => $id];
    }

    $stmt = $pdo->prepare('INSERT INTO brands (name, slug, logo_path, is_active) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $slug, $logoPath, $isActive]);
    return ['ok' => true, 'id' => (int)$pdo->lastInsertId()];
}

function tm_brand_delete(int $id): array
{
    $pdo = db();
    if (!$pdo || !tm_brands_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table brands indisponible.'];
    }
    $brand = tm_brand_get($id);
    if (!$brand) return ['ok' => false, 'error' => 'Marque introuvable.'];

    $stmt = $pdo->prepare('DELETE FROM brands WHERE id = ?');
    $stmt->execute([$id]);

    if (!empty($brand['logo_path'])) {
        tm_delete_local_file((string)$brand['logo_path']);
    }
    return ['ok' => true];
}
