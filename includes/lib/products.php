<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function tm_products_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'products');
    } catch (Throwable $e) {
        return false;
    }
}

function tm_product_images_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'product_images');
    } catch (Throwable $e) {
        return false;
    }
}

function tm_product_get(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name_join
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        LEFT JOIN brands b ON b.id = p.brand_id
        WHERE p.id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_product_get_by_slug(string $slug): ?array
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name_join
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        LEFT JOIN brands b ON b.id = p.brand_id
        WHERE p.slug = ? LIMIT 1');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** @return array<int,array<string,mixed>> */
function tm_products_all(bool $onlyActive = false): array
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) return [];
    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name_join,
            (SELECT COUNT(*) FROM product_images pi WHERE pi.product_id = p.id) AS images_count
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id';
    if ($onlyActive) $sql .= ' WHERE p.is_active = 1';
    $sql .= ' ORDER BY p.created_at DESC, p.id DESC';
    return $pdo->query($sql)->fetchAll() ?: [];
}

/** @return array<int,array<string,mixed>> */
function tm_product_images(int $productId): array
{
    $pdo = db();
    if (!$pdo || !tm_product_images_table_ready($pdo)) return [];
    $stmt = $pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC');
    $stmt->execute([$productId]);
    return $stmt->fetchAll() ?: [];
}

function tm_product_slug_exists(string $slug, ?int $ignoreId = null): bool
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) return false;
    if ($ignoreId !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $ignoreId]);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE slug = ?');
        $stmt->execute([$slug]);
    }
    return (int)$stmt->fetchColumn() > 0;
}

function tm_product_make_unique_slug(string $name, ?int $ignoreId = null): string
{
    $base = tm_slugify($name);
    $slug = $base;
    $i = 2;
    while (tm_product_slug_exists($slug, $ignoreId)) {
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

function tm_product_sync_primary_image(PDO $pdo, int $productId): void
{
    if (!tm_product_images_table_ready($pdo)) return;
    $stmt = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC LIMIT 1');
    $stmt->execute([$productId]);
    $path = $stmt->fetchColumn();
    $stmt2 = $pdo->prepare('UPDATE products SET image_path = ? WHERE id = ?');
    $stmt2->execute([$path ?: null, $productId]);
}

/**
 * @param array<string,mixed> $input
 * @param array<string,mixed>|null $imagesFiles $_FILES['images'] style array
 * @return array{ok:bool,error?:string,id?:int}
 */
function tm_product_save(array $input, ?array $imagesFiles = null): array
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table products indisponible.'];
    }

    $id = isset($input['id']) && (string)$input['id'] !== '' ? (int)$input['id'] : null;
    $name = trim((string)($input['name'] ?? ''));
    $categoryId = (int)($input['category_id'] ?? 0) ?: null;
    $brandId = (int)($input['brand_id'] ?? 0) ?: null;
    $brandName = trim((string)($input['brand_name'] ?? ''));
    $reference = trim((string)($input['reference'] ?? ''));
    $shortDescription = trim((string)($input['short_description'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $stockStatus = trim((string)($input['stock_status'] ?? 'in_stock'));
    $isFeatured = !empty($input['is_featured']) ? 1 : 0;
    $isActive = !empty($input['is_active']) ? 1 : 0;

    $allowedStock = ['in_stock', 'on_order', 'out_of_stock'];
    if (!in_array($stockStatus, $allowedStock, true)) {
        $stockStatus = 'in_stock';
    }

    if ($name === '') {
        return ['ok' => false, 'error' => 'Le nom du produit est obligatoire.'];
    }

    $existing = $id ? tm_product_get($id) : null;
    if ($id && !$existing) {
        return ['ok' => false, 'error' => 'Produit introuvable.'];
    }

    // Resolve brand name from brand_id if empty
    if ($brandId && $brandName === '' && db_has_table($pdo, 'brands')) {
        $st = $pdo->prepare('SELECT name FROM brands WHERE id = ? LIMIT 1');
        $st->execute([$brandId]);
        $brandName = (string)($st->fetchColumn() ?: '');
    }

    $slug = tm_product_make_unique_slug($name, $id);

    if ($id) {
        $stmt = $pdo->prepare('UPDATE products SET category_id=?, brand_id=?, brand_name=?, name=?, slug=?, reference=?, description=?, short_description=?, stock_status=?, is_featured=?, is_active=? WHERE id=?');
        $stmt->execute([
            $categoryId, $brandId, ($brandName !== '' ? $brandName : null), $name, $slug,
            ($reference !== '' ? $reference : null),
            ($description !== '' ? $description : null),
            ($shortDescription !== '' ? $shortDescription : null),
            $stockStatus, $isFeatured, $isActive, $id
        ]);
        $productId = $id;
    } else {
        $stmt = $pdo->prepare('INSERT INTO products (category_id, brand_id, brand_name, name, slug, reference, description, short_description, stock_status, is_featured, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $categoryId, $brandId, ($brandName !== '' ? $brandName : null), $name, $slug,
            ($reference !== '' ? $reference : null),
            ($description !== '' ? $description : null),
            ($shortDescription !== '' ? $shortDescription : null),
            $stockStatus, $isFeatured, $isActive
        ]);
        $productId = (int)$pdo->lastInsertId();
    }

    // Multiple images upload
    if ($imagesFiles && isset($imagesFiles['name']) && is_array($imagesFiles['name'])) {
        $count = count($imagesFiles['name']);
        $existingImages = tm_product_images($productId);
        $hasPrimary = false;
        foreach ($existingImages as $img) {
            if (!empty($img['is_primary'])) { $hasPrimary = true; break; }
        }
        $sortStart = count($existingImages);
        $uploadDir = dirname(__DIR__, 2) . '/uploads/products';
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name' => $imagesFiles['name'][$i] ?? '',
                'type' => $imagesFiles['type'][$i] ?? '',
                'tmp_name' => $imagesFiles['tmp_name'][$i] ?? '',
                'error' => $imagesFiles['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $imagesFiles['size'][$i] ?? 0,
            ];
            if ((int)$file['error'] === UPLOAD_ERR_NO_FILE) continue;
            $upload = tm_upload_image($file, $uploadDir, 'product');
            if (!$upload['ok']) {
                // Keep saved product; report upload issue.
                return ['ok' => false, 'error' => 'Produit enregistré, mais erreur image : ' . ($upload['error'] ?? 'upload impossible'), 'id' => $productId];
            }
            $path = 'uploads/products/' . ($upload['path'] ?? '');
            $isPrimary = (!$hasPrimary && $i === 0) ? 1 : 0;
            if (tm_product_images_table_ready($pdo)) {
                $stmtImg = $pdo->prepare('INSERT INTO product_images (product_id, image_path, sort_order, is_primary) VALUES (?, ?, ?, ?)');
                $stmtImg->execute([$productId, $path, $sortStart + $i, $isPrimary]);
                if ($isPrimary) $hasPrimary = true;
            } else {
                // fallback to single image_path on products table
                $pdo->prepare('UPDATE products SET image_path = ? WHERE id = ? AND (image_path IS NULL OR image_path = "")')->execute([$path, $productId]);
            }
        }
    }

    tm_product_sync_primary_image($pdo, $productId);
    return ['ok' => true, 'id' => $productId];
}

function tm_product_delete(int $id): array
{
    $pdo = db();
    if (!$pdo || !tm_products_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table products indisponible.'];
    }
    $product = tm_product_get($id);
    if (!$product) return ['ok' => false, 'error' => 'Produit introuvable.'];

    $images = tm_product_images($id);
    // delete DB row (cascade deletes product_images rows)
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);

    // delete files
    foreach ($images as $img) {
        if (!empty($img['image_path'])) tm_delete_local_file((string)$img['image_path']);
    }
    if (!empty($product['image_path'])) {
        // in case image_path not in product_images
        $inList = false;
        foreach ($images as $img) { if (($img['image_path'] ?? '') === $product['image_path']) { $inList = true; break; } }
        if (!$inList) tm_delete_local_file((string)$product['image_path']);
    }

    return ['ok' => true];
}

function tm_product_image_delete(int $imageId): array
{
    $pdo = db();
    if (!$pdo || !tm_product_images_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table product_images indisponible.'];
    }
    $stmt = $pdo->prepare('SELECT * FROM product_images WHERE id = ? LIMIT 1');
    $stmt->execute([$imageId]);
    $img = $stmt->fetch();
    if (!$img) return ['ok' => false, 'error' => 'Image introuvable.'];

    $productId = (int)$img['product_id'];
    $pdo->prepare('DELETE FROM product_images WHERE id = ?')->execute([$imageId]);
    if (!empty($img['image_path'])) tm_delete_local_file((string)$img['image_path']);

    // ensure there is a primary image left
    $remaining = tm_product_images($productId);
    if (!empty($remaining)) {
        $hasPrimary = false;
        foreach ($remaining as $r) { if (!empty($r['is_primary'])) { $hasPrimary = true; break; } }
        if (!$hasPrimary) {
            $pdo->prepare('UPDATE product_images SET is_primary = 1 WHERE id = ?')->execute([(int)$remaining[0]['id']]);
        }
    }
    tm_product_sync_primary_image($pdo, $productId);

    return ['ok' => true, 'product_id' => $productId];
}

function tm_product_image_set_primary(int $imageId): array
{
    $pdo = db();
    if (!$pdo || !tm_product_images_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Table product_images indisponible.'];
    }
    $stmt = $pdo->prepare('SELECT * FROM product_images WHERE id = ? LIMIT 1');
    $stmt->execute([$imageId]);
    $img = $stmt->fetch();
    if (!$img) return ['ok' => false, 'error' => 'Image introuvable.'];
    $productId = (int)$img['product_id'];
    $pdo->prepare('UPDATE product_images SET is_primary = 0 WHERE product_id = ?')->execute([$productId]);
    $pdo->prepare('UPDATE product_images SET is_primary = 1 WHERE id = ?')->execute([$imageId]);
    tm_product_sync_primary_image($pdo, $productId);
    return ['ok' => true, 'product_id' => $productId];
}

/** @return array<int,array<string,mixed>> */
function tm_public_products_from_db(bool $onlyActive = true): array
{
    $rows = tm_products_all($onlyActive);
    $mapped = [];
    foreach ($rows as $p) {
        $images = tm_product_images((int)$p['id']);
        $gallery = [];
        foreach ($images as $img) {
            $path = trim((string)($img['image_path'] ?? ''));
            if ($path !== '') $gallery[] = $path;
        }
        $main = trim((string)($p['image_path'] ?? ''));
        if ($main === '' && !empty($gallery)) $main = $gallery[0];
        if ($main !== '' && empty($gallery)) $gallery[] = $main;
        $mapped[] = [
            'id' => (int)$p['id'],
            'name' => (string)($p['name'] ?? ''),
            'slug' => (string)($p['slug'] ?? ''),
            'brand' => (string)($p['brand_name'] ?: ($p['brand_name_join'] ?? '')),
            'category' => (string)($p['category_name'] ?? ''),
            'category_slug' => (string)($p['category_slug'] ?? ''),
            'ref' => (string)($p['reference'] ?? ''),
            'badge' => !empty($p['is_featured']) ? 'Populaire' : 'Disponible',
            'image' => $main,
            'gallery' => $gallery,
            'short_description' => (string)($p['short_description'] ?? ''),
            'description' => (string)($p['description'] ?? ''),
            'features' => [],
            'compatibility' => array_values(array_filter([(string)($p['brand_name'] ?: ($p['brand_name_join'] ?? ''))])),
            'availability' => match ((string)($p['stock_status'] ?? 'in_stock')) {
                'on_order' => 'Sur commande',
                'out_of_stock' => 'Indisponible',
                default => 'Sur demande',
            },
        ];
    }
    return $mapped;
}
