<?php
// Global site configuration (fallbacks; DB settings can override via bootstrap/helpers)

if (session_status() === PHP_SESSION_NONE) {
    // Session may already be started by bootstrap.
}

$siteName = "T&M Tunning Parts";
$siteTagline = "Pièces détachées poids lourds - Europe";
$whatsappNumber = "33768235333"; // international format without +
$whatsappNumberDisplay = "+33 7 68 23 53 33";
$whatsappLink = "https://wa.me/" . $whatsappNumber;
$contactEmail = '';
$contactPhone = $whatsappNumberDisplay;
$shippingZone = "Toute l'Europe";

$brandList = ["Scania", "Volvo", "Mercedes-Benz", "MAN", "DAF", "Renault Trucks", "Iveco"];

$navLinks = [
    ["label" => "Accueil", "href" => "index.php#accueil", "key" => "home"],
    ["label" => "Marques", "href" => "marques.php", "key" => "brands"],
    ["label" => "Catalogue", "href" => "catalogue.php", "key" => "catalogue"],
    ["label" => "Pourquoi nous", "href" => "apropos.php", "key" => "about"],
    ["label" => "Devis", "href" => "devis.php", "key" => "quote"],
    ["label" => "Contact", "href" => "contact.php", "key" => "contact"],
];

// If backend bootstrap is available, override key settings from DB.
$bootstrapPath = __DIR__ . '/../includes/bootstrap.php';
if (is_file($bootstrapPath)) {
    require_once $bootstrapPath;
    if (function_exists('tm_setting')) {
        $siteName = tm_setting('site_name', $siteName);
        $siteTagline = tm_setting('site_tagline', $siteTagline);
        $whatsappNumber = preg_replace('/\D+/', '', tm_setting('whatsapp_number', $whatsappNumber)) ?: $whatsappNumber;
        $whatsappNumberDisplay = tm_setting('whatsapp_number_display', $whatsappNumberDisplay);
        $whatsappLink = 'https://wa.me/' . $whatsappNumber;
        $contactEmail = tm_setting('contact_email', $contactEmail);
        $contactPhone = tm_setting('contact_phone', $whatsappNumberDisplay);
        $shippingZone = tm_setting('shipping_zone', $shippingZone);
    }

    // Override brands strip/list from DB when available (admin-managed brands).
    $brandsLibPath = __DIR__ . '/../includes/lib/brands.php';
    if (is_file($brandsLibPath)) {
        require_once $brandsLibPath;
    }
    if (function_exists('tm_brands_all') && function_exists('tm_brands_table_ready') && tm_brands_table_ready()) {
        try {
            $dbBrands = tm_brands_all(true);
            if (!empty($dbBrands)) {
                $names = [];
                foreach ($dbBrands as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name !== '') {
                        $names[] = $name;
                    }
                }
                if (!empty($names)) {
                    $brandList = $names;
                }
            }
        } catch (Throwable $e) {
            // Keep fallback brands.
        }
    }
}
