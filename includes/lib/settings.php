<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

/**
 * @return array<string,string>
 */
function tm_settings_defaults(): array
{
    return [
        'site_name' => 'T&M Tunning Parts',
        'site_tagline' => 'Pièces détachées poids lourds - Europe',
        'whatsapp_number' => '33768235333',
        'whatsapp_number_display' => '+33 7 68 23 53 33',
        'contact_email' => '',
        'contact_phone' => '+33 7 68 23 53 33',
        'shipping_zone' => 'Toute l\'Europe',
    ];
}

function tm_setting(string $key, ?string $default = null): string
{
    $defaults = tm_settings_defaults();
    $fallback = $default ?? ($defaults[$key] ?? '');
    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        if (!db_has_table($pdo, 'site_settings')) {
            return $fallback;
        }
        $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        if ($value === false || $value === null) {
            return $fallback;
        }
        return (string)$value;
    } catch (Throwable $e) {
        error_log('[TM settings] ' . $e->getMessage());
        return $fallback;
    }
}

function tm_set_setting(string $key, string $value): bool
{
    $pdo = db();
    if (!$pdo) return false;
    try {
        if (!db_has_table($pdo, 'site_settings')) return false;
        $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP');
        $stmt->execute([$key, $value]);
        return true;
    } catch (Throwable $e) {
        error_log('[TM settings set] ' . $e->getMessage());
        return false;
    }
}

/** @param array<string,string> $settings */
function tm_set_settings(array $settings): bool
{
    $ok = true;
    foreach ($settings as $k => $v) {
        $ok = tm_set_setting((string)$k, (string)$v) && $ok;
    }
    return $ok;
}

function tm_whatsapp_link(?string $message = null): string
{
    $number = preg_replace('/\D+/', '', tm_setting('whatsapp_number', '33768235333')) ?: '33768235333';
    $link = 'https://wa.me/' . $number;
    if ($message !== null && $message !== '') {
        $link .= '?text=' . rawurlencode($message);
    }
    return $link;
}
