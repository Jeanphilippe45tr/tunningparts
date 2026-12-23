<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

function db(): ?PDO
{
    try {
        return tm_pdo();
    } catch (Throwable $e) {
        error_log('[TM DB] ' . $e->getMessage());
        return null;
    }
}

function db_has_table(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $stmt->execute([$table]);
    return (int)$stmt->fetchColumn() > 0;
}
