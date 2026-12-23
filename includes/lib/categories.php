<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function tm_categories_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'categories');
    } catch (Throwable $e) {
        return false;
    }
}

function tm_category_get(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_categories_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_category_slug_exists(string $slug, ?int $ignoreId = null): bool
{
    $pdo = db();
    if (!$pdo || !tm_categories_table_ready($pdo)) return false;
    if ($ignoreId !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $ignoreId]);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE slug = ?');
        $stmt->execute([$slug]);
    }
    return (int)$stmt->fetchColumn() > 0;
}

function tm_category_make_unique_slug(string $name, ?int $ignoreId = null): string
{
    $base = tm_slugify($name);
    $slug = $base;
    $i = 2;
    while (tm_category_slug_exists($slug, $ignoreId)) {
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

/** @return array<int,array<string,mixed>> */
function tm_categories_all(bool $onlyActive = false): array
{
    $pdo = db();
    if (!$pdo || !tm_categories_table_ready($pdo)) return [];
    $sql = 'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS products_count FROM categories c';
    if ($onlyActive) $sql .= ' WHERE c.is_active = 1';
    $sql .= ' ORDER BY c.name ASC, c.id DESC';
    return $pdo->query($sql)->fetchAll() ?: [];
}

/**
 * @param array<string,mixed> $input
 * @param array{name?:string,tmp_name?:string,error?:int,size?:int}|null $imageFile
 * @return array{ok:bool,error?:string,id?:int}
 */
function tm_category_save(array $input, ?array $imageFile = null): array
{
    $pdo = db();
    if (!$pdo || !tm_categories_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table categories indisponible.'];
    }

    $id = isset($input['id']) && (string)$input['id'] !== '' ? (int)$input['id'] : null;
    $name = trim((string)($input['name'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $isActive = !empty($input['is_active']) ? 1 : 0;

    if ($name === '') {
        return ['ok' => false, 'error' => 'Le nom de la catÃ©gorie est obligatoire.'];
    }

    $slug = tm_category_make_unique_slug($name, $id);
    $existing = $id ? tm_category_get($id) : null;
    if ($id && !$existing) {
        return ['ok' => false, 'error' => 'CatÃ©gorie introuvable.'];
    }

    $imagePath = $existing['image_path'] ?? null;
    if ($imageFile && (int)($imageFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = tm_upload_image($imageFile, dirname(__DIR__, 2) . '/uploads/categories', 'category');
        if (!$upload['ok']) {
            return ['ok' => false, 'error' => $upload['error'] ?? 'Upload image impossible.'];
        }
        $newPath = 'uploads/categories/' . ($upload['path'] ?? '');
        if (!empty($imagePath)) {
            tm_delete_local_file((string)$imagePath);
        }
        $imagePath = $newPath;
    }

    if ($id) {
        $stmt = $pdo->prepare('UPDATE categories SET name = ?, slug = ?, description = ?, image_path = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$name, $slug, $description !== '' ? $description : null, $imagePath, $isActive, $id]);
        return ['ok' => true, 'id' => $id];
    }

    $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description, image_path, is_active) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $slug, $description !== '' ? $description : null, $imagePath, $isActive]);
    return ['ok' => true, 'id' => (int)$pdo->lastInsertId()];
}

function tm_category_delete(int $id): array
{
    $pdo = db();
    if (!$pdo || !tm_categories_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table categories indisponible.'];
    }
    $cat = tm_category_get($id);
    if (!$cat) return ['ok' => false, 'error' => 'CatÃ©gorie introuvable.'];

    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);

    if (!empty($cat['image_path'])) {
        tm_delete_local_file((string)$cat['image_path']);
    }

    return ['ok' => true];
}

