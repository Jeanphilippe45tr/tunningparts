<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
tm_admin_require_login();
$admin = tm_admin_current_user();
$adminPageTitle = $adminPageTitle ?? 'Administration';
$currentAdminPage = $currentAdminPage ?? '';
$adminName = $admin['username'] ?? 'Admin';
$flash = tm_flash_get();

function admin_nav_active(string $key, string $current): string {
    return $key === $current ? ' is-active' : '';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>T&M Admin | <?php echo e($adminPageTitle); ?></title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
      <div class="admin-sidebar-top">
        <a class="admin-brand" href="index.php" aria-label="T&M Admin">
          <span class="admin-brand-mark">T&amp;M</span>
          <span class="admin-brand-text">
            <strong>Tunning Parts</strong>
            <small>Espace administrateur</small>
          </span>
        </a>
        <button class="admin-sidebar-close" id="sidebarClose" aria-label="Fermer le menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <nav class="admin-nav">
        <p class="admin-nav-label">Gestion</p>
        <a class="admin-nav-link<?php echo admin_nav_active('dashboard', $currentAdminPage); ?>" href="index.php">
          <i class="fa-solid fa-chart-line"></i><span>Tableau de bord</span>
        </a>
        <a class="admin-nav-link<?php echo admin_nav_active('orders', $currentAdminPage); ?>" href="orders.php">
          <i class="fa-solid fa-box-open"></i><span>Commandes</span>
        </a>
        <a class="admin-nav-link<?php echo admin_nav_active('categories', $currentAdminPage); ?>" href="categories.php">
          <i class="fa-solid fa-tags"></i><span>Catégories</span>
        </a>
        <a class="admin-nav-link<?php echo admin_nav_active('brands', $currentAdminPage); ?>" href="brands.php">
          <i class="fa-solid fa-copyright"></i><span>Marques</span>
        </a>
        <a class="admin-nav-link<?php echo admin_nav_active('products', $currentAdminPage); ?>" href="products.php">
          <i class="fa-solid fa-screwdriver-wrench"></i><span>Produits</span>
        </a>

        <p class="admin-nav-label">Site</p>
        <a class="admin-nav-link<?php echo admin_nav_active('settings', $currentAdminPage); ?>" href="settings.php">
          <i class="fa-solid fa-gear"></i><span>Réglages</span>
        </a>
        <a class="admin-nav-link<?php echo admin_nav_active('profile', $currentAdminPage); ?>" href="profile.php">
          <i class="fa-solid fa-key"></i><span>Mot de passe</span>
        </a>
        <a class="admin-nav-link" href="../index.php" target="_blank" rel="noopener">
          <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Voir le site</span>
        </a>
      </nav>

      <div class="admin-sidebar-foot">
        <div class="admin-user-chip">
          <div class="admin-user-avatar"><?php echo e(strtoupper(substr((string)$adminName, 0, 1))); ?></div>
          <div class="admin-user-meta">
            <strong><?php echo e((string)$adminName); ?></strong>
            <span>Administrateur</span>
          </div>
        </div>
        <form action="actions/logout.php" method="post">
          <?php echo tm_csrf_field(); ?>
          <button type="submit" class="admin-logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span>
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main-wrap">
      <header class="admin-topbar">
        <button class="admin-menu-btn" id="sidebarOpen" aria-label="Ouvrir le menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="admin-topbar-title">
          <p class="admin-topbar-kicker">T&M Tunning Parts</p>
          <h1><?php echo e($adminPageTitle); ?></h1>
        </div>
        <div class="admin-topbar-actions">
          <a class="admin-topbar-link" href="../index.php" target="_blank" rel="noopener" title="Voir le site">
            <i class="fa-solid fa-globe"></i>
          </a>
        </div>
      </header>

      <main class="admin-main">
        <?php if ($flash): ?>
          <div class="admin-alert admin-alert-<?php echo e($flash['type']); ?>">
            <i class="fa-solid <?php echo $flash['type'] === 'success' ? 'fa-circle-check' : ($flash['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-info'); ?>"></i>
            <span><?php echo e($flash['message']); ?></span>
          </div>
        <?php endif; ?>
