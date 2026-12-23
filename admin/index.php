<?php
declare(strict_types=1);

$adminPageTitle = 'Tableau de bord';
$currentAdminPage = 'dashboard';
require_once __DIR__ . '/includes/layout_top.php';

$pdo = db();
$dbReady = $pdo instanceof PDO;

$stats = [
    'orders_total' => 0,
    'orders_new' => 0,
    'products_total' => 0,
    'categories_total' => 0,
];
$recentOrders = [];
$dbError = null;

if ($dbReady) {
    try {
        $hasOrders = db_has_table($pdo, 'orders');
        $hasProducts = db_has_table($pdo, 'products');
        $hasCategories = db_has_table($pdo, 'categories');

        if ($hasOrders) {
            $stats['orders_total'] = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
            $stats['orders_new'] = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
            $recentOrders = $pdo->query("SELECT id, order_number, customer_name, phone, part_name, truck_brand, status, created_at, source_page
                FROM orders ORDER BY created_at DESC, id DESC LIMIT 8")->fetchAll() ?: [];
        }
        if ($hasProducts) {
            $stats['products_total'] = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        }
        if ($hasCategories) {
            $stats['categories_total'] = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        }
    } catch (Throwable $e) {
        $dbError = "Impossible de charger certaines données. Vérifiez que la base est importée.";
        error_log('[TM admin dashboard] ' . $e->getMessage());
    }
} else {
    $dbError = "Connexion base de données indisponible. Vérifiez config/database.php puis importez database/backend_schema.sql.";
}
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Vue d'ensemble</p>
    <h2>Bienvenue, <?php echo e((string)$adminName); ?></h2>
    <p>Gérez les commandes, produits, catégories et réglages du site depuis cet espace.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="../index.php" target="_blank" rel="noopener">
      <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Voir le site</span>
    </a>
    <a class="admin-btn admin-btn-primary" href="orders.php">
      <i class="fa-solid fa-box-open"></i><span>Voir les commandes</span>
    </a>
  </div>
</div>

<?php if ($dbError): ?>
  <div class="admin-alert admin-alert-error">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span><?php echo e($dbError); ?></span>
  </div>
<?php endif; ?>

<section class="admin-stats-grid" aria-label="Statistiques">
  <article class="admin-stat-card">
    <div class="admin-stat-top">
      <div>
        <p class="admin-stat-label">Commandes totales</p>
      </div>
      <div class="admin-stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
    </div>
    <p class="admin-stat-value"><?php echo (int)$stats['orders_total']; ?></p>
    <p class="admin-stat-meta">Demandes/devis reçus depuis le site</p>
  </article>

  <article class="admin-stat-card">
    <div class="admin-stat-top">
      <div>
        <p class="admin-stat-label">Nouvelles commandes</p>
      </div>
      <div class="admin-stat-icon amber"><i class="fa-solid fa-bell"></i></div>
    </div>
    <p class="admin-stat-value"><?php echo (int)$stats['orders_new']; ?></p>
    <p class="admin-stat-meta">À traiter en priorité</p>
  </article>

  <article class="admin-stat-card">
    <div class="admin-stat-top">
      <div>
        <p class="admin-stat-label">Produits</p>
      </div>
      <div class="admin-stat-icon blue"><i class="fa-solid fa-screwdriver-wrench"></i></div>
    </div>
    <p class="admin-stat-value"><?php echo (int)$stats['products_total']; ?></p>
    <p class="admin-stat-meta">Articles enregistrés dans le catalogue</p>
  </article>

  <article class="admin-stat-card">
    <div class="admin-stat-top">
      <div>
        <p class="admin-stat-label">Catégories</p>
      </div>
      <div class="admin-stat-icon green"><i class="fa-solid fa-tags"></i></div>
    </div>
    <p class="admin-stat-value"><?php echo (int)$stats['categories_total']; ?></p>
    <p class="admin-stat-meta">Catégories visibles/ciblables</p>
  </article>
</section>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Commandes récentes</h3>
        <p>Les dernières demandes reçues depuis le site.</p>
      </div>
      <a class="admin-btn admin-btn-ghost admin-btn-sm" href="orders.php">
        <span>Tout voir</span><i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
    <div class="admin-card-body no-pad-top">
      <?php if (!$dbReady || !db_has_table($pdo, 'orders')): ?>
        <div class="admin-empty">
          <i class="fa-solid fa-database"></i>
          <p>La table <strong>orders</strong> n'est pas disponible. Importez le schéma SQL pour activer la réception des commandes.</p>
        </div>
      <?php elseif (empty($recentOrders)): ?>
        <div class="admin-empty">
          <i class="fa-solid fa-inbox"></i>
          <p>Aucune commande pour le moment. Les demandes du formulaire apparaîtront ici.</p>
        </div>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Commande</th>
                <th>Client</th>
                <th>Pièce</th>
                <th>Statut</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentOrders as $order): ?>
                <tr>
                  <td>
                    <div class="cell-main">
                      <strong><?php echo e((string)($order['order_number'] ?: '#' . $order['id'])); ?></strong>
                      <span><?php echo e((string)($order['source_page'] ?: 'website')); ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="cell-main">
                      <strong><?php echo e((string)($order['customer_name'] ?: '-')); ?></strong>
                      <span><?php echo e((string)($order['phone'] ?: 'Sans téléphone')); ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="cell-main">
                      <strong><?php echo e((string)($order['part_name'] ?: '-')); ?></strong>
                      <span><?php echo e((string)($order['truck_brand'] ?: 'Marque non précisée')); ?></span>
                    </div>
                  </td>
                  <td>
                    <?php $status = (string)($order['status'] ?? 'new'); ?>
                    <span class="badge <?php echo e(tm_status_badge_class($status)); ?>"><?php echo e(tm_status_label($status)); ?></span>
                  </td>
                  <td><?php echo e(tm_format_datetime(isset($order['created_at']) ? (string)$order['created_at'] : null)); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Actions rapides</h3>
        <p>Les prochaines tâches de gestion du site.</p>
      </div>
    </div>
    <div class="admin-card-body">
      <div class="admin-quick-list">
        <a class="admin-quick-item" href="orders.php">
          <div class="admin-quick-icon"><i class="fa-solid fa-box-open"></i></div>
          <div>
            <strong>Gérer les commandes</strong>
            <span>Consulter les demandes et mettre à jour les statuts</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>

        <a class="admin-quick-item" href="categories.php">
          <div class="admin-quick-icon"><i class="fa-solid fa-tags"></i></div>
          <div>
            <strong>Gérer les catégories</strong>
            <span>Créer, modifier, supprimer avec image</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>
        <a class="admin-quick-item" href="brands.php">
          <div class="admin-quick-icon"><i class="fa-solid fa-tags"></i></div>
          <div>
            <strong>Gérer les Marque</strong>
            <span>Créer, modifier, supprimer avec image</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>
        <a class="admin-quick-item" href="products.php">
          <div class="admin-quick-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
          <div>
            <strong>Gérer les produits</strong>
            <span>Ajouter des articles avec plusieurs images</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>
        <a class="admin-quick-item" href="settings.php">
          <div class="admin-quick-icon"><i class="fa-brands fa-whatsapp"></i></div>
          <div>
            <strong>Réglages WhatsApp / site</strong>
            <span>Changer le numéro WhatsApp et infos du site</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>
        <a class="admin-quick-item" href="profile.php">
          <div class="admin-quick-icon"><i class="fa-solid fa-key"></i></div>
          <div>
            <strong>Changer le mot de passe</strong>
            <span>Sécuriser l'accès administrateur</span>
          </div>
          <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
        </a>
      </div>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
