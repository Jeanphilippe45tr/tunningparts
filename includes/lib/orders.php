<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function tm_orders_table_ready(?PDO $pdo = null): bool
{
    $pdo = $pdo ?: db();
    if (!$pdo) return false;
    try {
        return db_has_table($pdo, 'orders');
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * @param array<string,mixed> $data
 * @return array{ok:bool,order_id?:int,order_number?:string,error?:string}
 */
function tm_create_order(array $data): array
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return ['ok' => false, 'error' => 'Base de donnÃ©es indisponible.'];
    }

    $name = trim((string)($data['customer_name'] ?? ''));
    $part = trim((string)($data['part_name'] ?? ''));
    $brand = trim((string)($data['truck_brand'] ?? ''));

    if ($name === '' || $part === '' || $brand === '') {
        return ['ok' => false, 'error' => 'Champs obligatoires manquants.'];
    }

    $orderNumber = tm_order_number();
    $stmt = $pdo->prepare('INSERT INTO orders
        (order_number, customer_name, phone, email, truck_brand, truck_model, part_name, part_reference, quantity, country, message, source_page, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    $stmt->execute([
        $orderNumber,
        $name,
        trim((string)($data['phone'] ?? '')) ?: null,
        trim((string)($data['email'] ?? '')) ?: null,
        $brand,
        trim((string)($data['truck_model'] ?? '')) ?: null,
        $part,
        trim((string)($data['part_reference'] ?? '')) ?: null,
        trim((string)($data['quantity'] ?? '')) ?: null,
        trim((string)($data['country'] ?? '')) ?: null,
        trim((string)($data['message'] ?? '')) ?: null,
        trim((string)($data['source_page'] ?? 'website')) ?: 'website',
        'new',
    ]);

    return [
        'ok' => true,
        'order_id' => (int)$pdo->lastInsertId(),
        'order_number' => $orderNumber,
    ];
}

function tm_get_order(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) return null;
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * @return array{items:array<int,array<string,mixed>>,total:int,page:int,pages:int}
 */
function tm_get_orders(array $filters = [], int $page = 1, int $perPage = 20): array
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return ['items' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
    }

    $where = [];
    $params = [];
    $status = trim((string)($filters['status'] ?? ''));
    $q = trim((string)($filters['q'] ?? ''));

    if ($status !== '') {
        $where[] = 'status = ?';
        $params[] = $status;
    }
    if ($q !== '') {
        $where[] = '(order_number LIKE ? OR customer_name LIKE ? OR phone LIKE ? OR part_name LIKE ? OR truck_brand LIKE ? OR truck_model LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like, $like, $like);
    }

    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders $whereSql");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $pages = max(1, (int)ceil($total / max(1, $perPage)));
    $page = min(max(1, $page), $pages);
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT * FROM orders $whereSql ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET $offset";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll() ?: [];

    return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function tm_update_order_status(int $id, string $status, ?string $adminNote = null): bool
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) return false;

    $allowed = ['new','contacted','quoted','processing','shipped','closed','cancelled'];
    if (!in_array($status, $allowed, true)) return false;

    $stmt = $pdo->prepare('UPDATE orders SET status = ?, admin_note = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
    return $stmt->execute([$status, $adminNote, $id]);
}

function tm_order_status_options(): array
{
    return [
        'new' => 'Nouveau',
        'contacted' => 'ContactÃ©',
        'quoted' => 'Devis envoyÃ©',
        'processing' => 'En cours',
        'shipped' => 'ExpÃ©diÃ©',
        'closed' => 'ClÃ´turÃ©',
        'cancelled' => 'AnnulÃ©',
    ];
}

