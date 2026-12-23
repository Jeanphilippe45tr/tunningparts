<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();

if (!tm_is_post()) {
    tm_redirect('../settings.php');
}

tm_require_csrf();

$siteName = trim((string)($_POST['site_name'] ?? ''));
$siteTagline = trim((string)($_POST['site_tagline'] ?? ''));
$waNumberRaw = trim((string)($_POST['whatsapp_number'] ?? ''));
$waDisplay = trim((string)($_POST['whatsapp_number_display'] ?? ''));
$contactPhone = trim((string)($_POST['contact_phone'] ?? ''));
$contactEmail = trim((string)($_POST['contact_email'] ?? ''));
$shippingZone = trim((string)($_POST['shipping_zone'] ?? ''));

$waNumber = preg_replace('/\D+/', '', $waNumberRaw) ?: '';

if ($siteName === '') {
    tm_flash('error', 'Le nom du site est obligatoire.');
    tm_redirect('../settings.php');
}
if ($waNumber === '' || strlen($waNumber) < 8) {
    tm_flash('error', 'Numéro WhatsApp invalide. Utilisez le format international sans + (ex: 33768235333).');
    tm_redirect('../settings.php');
}
if ($contactEmail !== '' && !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
    tm_flash('error', 'Adresse email invalide.');
    tm_redirect('../settings.php');
}

if ($waDisplay === '') {
    $waDisplay = '+' . $waNumber;
}
if ($contactPhone === '') {
    $contactPhone = $waDisplay;
}

$ok = tm_set_settings([
    'site_name' => $siteName,
    'site_tagline' => $siteTagline,
    'whatsapp_number' => $waNumber,
    'whatsapp_number_display' => $waDisplay,
    'contact_phone' => $contactPhone,
    'contact_email' => $contactEmail,
    'shipping_zone' => $shippingZone,
]);

if (!$ok) {
    tm_flash('error', "Impossible d'enregistrer les réglages (vérifiez la base de données / table site_settings).");
    tm_redirect('../settings.php');
}

tm_flash('success', 'Réglages enregistrés avec succès.');
tm_redirect('../settings.php');
