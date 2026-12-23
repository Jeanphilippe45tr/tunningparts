<?php
require_once __DIR__ . '/../config/site.php';

$pageTitle = $pageTitle ?? ($siteName . ' | ' . $siteTagline);
$pageDescription = $pageDescription ?? "T&M Tunning Parts - Pièces détachées poids lourds pour Scania, Volvo, Mercedes, MAN, DAF, Renault Trucks. Expédition rapide dans toute l'Europe. Commande facile via WhatsApp.";
$pageCss = $pageCss ?? [];
$tmCsrfToken = function_exists('tm_csrf_token') ? tm_csrf_token() : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/common.css">
  <?php foreach ($pageCss as $cssFile): ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($cssFile, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endforeach; ?>
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
