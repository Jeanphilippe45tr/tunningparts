<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/lib/orders.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Méthode non autorisée.']);
    exit;
}

$raw = file_get_contents('php://input');
$payload = [];
if (is_string($raw) && trim($raw) !== '') {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $payload = $decoded;
    }
}
if (empty($payload)) {
    $payload = $_POST;
}

$csrf = (string)($payload['_csrf'] ?? '');
if (!tm_verify_csrf($csrf)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'error' => 'Session invalide. Rechargez la page.']);
    exit;
}

$name = trim((string)($payload['name'] ?? ''));
$phone = trim((string)($payload['phone'] ?? ''));
$brand = trim((string)($payload['brand'] ?? ''));
$model = trim((string)($payload['model'] ?? ''));
$part = trim((string)($payload['part'] ?? ''));
$reference = trim((string)($payload['reference'] ?? ''));
$quantity = trim((string)($payload['quantity'] ?? ''));
$country = trim((string)($payload['country'] ?? ''));
$message = trim((string)($payload['message'] ?? ''));
$source = trim((string)($payload['source_page'] ?? 'website'));

if ($name === '' || $brand === '' || $part === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Champs obligatoires manquants.']);
    exit;
}

// Basic length guards
if (mb_strlen($name) > 150 || mb_strlen($part) > 180 || mb_strlen($message) > 5000) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Certaines données sont trop longues.']);
    exit;
}

$result = tm_create_order([
    'customer_name' => $name,
    'phone' => $phone,
    'truck_brand' => $brand,
    'truck_model' => $model,
    'part_name' => $part,
    'part_reference' => $reference,
    'quantity' => $quantity,
    'country' => $country,
    'message' => $message,
    'source_page' => $source !== '' ? $source : 'website',
]);

if (!$result['ok']) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $result['error'] ?? 'Impossible d’enregistrer la demande.']);
    exit;
}

echo json_encode([
    'ok' => true,
    'order_id' => $result['order_id'] ?? null,
    'order_number' => $result['order_number'] ?? null,
]);
