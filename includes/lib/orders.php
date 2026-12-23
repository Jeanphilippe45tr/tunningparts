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
        return ['ok' => false, 'error' => 'Base de données indisponible.'];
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

/** @return array<int,array<string,mixed>> */
function tm_orders_recent(int $limit = 20, ?string $status = null): array
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return [];
    }
    $limit = max(1, min(100, $limit));

    if ($status && $status !== 'all') {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC, id DESC LIMIT ' . $limit);
        $stmt->execute([$status]);
    } else {
        $stmt = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT ' . $limit);
    }

    return $stmt ? ($stmt->fetchAll() ?: []) : [];
}

function tm_order_get(int $id): ?array
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function tm_order_update_status(int $id, string $status, ?string $adminNote = null): bool
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return false;
    }
    $allowed = ['new','contacted','quoted','processing','shipped','closed','cancelled'];
    if (!in_array($status, $allowed, true)) {
        return false;
    }
    $stmt = $pdo->prepare('UPDATE orders SET status = ?, admin_note = ? WHERE id = ?');
    return $stmt->execute([$status, $adminNote !== null ? trim($adminNote) : null, $id]);
}

/** @return array<string,int> */
function tm_orders_status_counts(): array
{
    $pdo = db();
    $defaults = ['new'=>0,'contacted'=>0,'quoted'=>0,'processing'=>0,'shipped'=>0,'closed'=>0,'cancelled'=>0];
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return $defaults;
    }
    $rows = $pdo->query('SELECT status, COUNT(*) AS c FROM orders GROUP BY status')->fetchAll() ?: [];
    foreach ($rows as $row) {
        $status = (string)($row['status'] ?? '');
        if (array_key_exists($status, $defaults)) {
            $defaults[$status] = (int)$row['c'];
        }
    }
    return $defaults;
}

function tm_orders_count(): int
{
    $pdo = db();
    if (!$pdo || !tm_orders_table_ready($pdo)) {
        return 0;
    }
    return (int)($pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() ?: 0);
}
