<?php
declare(strict_types=1);

$adminPageTitle = 'Commandes';
$currentAdminPage = 'orders';
require_once __DIR__ . '/includes/layout_top.php';
require_once __DIR__ . '/../includes/lib/orders.php';

$pdo = db();
$dbReady = $pdo instanceof PDO && tm_orders_table_ready($pdo);

$status = tm_get('status');
$q = tm_get('q');
$page = max(1, (int)tm_get('page', '1'));
$perPage = 20;

$allowedStatuses = array_keys(tm_order_status_options());
if ($status !== '' && !in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$orders = ['items' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
$stats = ['total' => 0, 'new' => 0, 'processing' => 0, 'closed' => 0];
$error = null;

if ($dbReady) {
    try {
        $orders = tm_get_orders(['status' => $status, 'q' => $q], $page, $perPage);
        $stats['total'] = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $stats['new'] = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
        $stats['processing'] = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('contacted','quoted','processing')")->fetchColumn();
        $stats['closed'] = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('shipped','closed','cancelled')")->fetchColumn();
    } catch (Throwable $e) {
        $error = 'Erreur lors du chargement des commandes.';
        error_log('[TM admin orders] ' . $e->getMessage());
    }
} else {
    $error = 'Table des commandes indisponible. Importez database/backend_schema.sql.';
}

function tm_orders_query(array $overrides = []): string {
    $params = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '') unset($params[$k]); else $params[$k] = $v;
    }
    $query = http_build_query($params);
    return 'orders.php' . ($query ? ('?' . $query) : '');
}
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Ventes / demandes</p>
    <h2>Commandes & demandes de devis</h2>
    <p>Consultez les demandes reçues depuis le site et mettez à jour leur statut.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="index.php"><i class="fa-solid fa-arrow-left"></i><span>Dashboard</span></a>
  </div>
</div>

<?php if ($error): ?>
  <div class="admin-alert admin-alert-error"><i class="fa-solid fa-triangle-exclamation"></i><span><?php echo e($error); ?></span></div>
<?php endif; ?>

<section class="admin-stats-grid" aria-label="Statistiques commandes">
  <article class="admin-stat-card"><div class="admin-stat-top"><div><p class="admin-stat-label">Total</p></div><div class="admin-stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div></div><p class="admin-stat-value"><?php echo (int)$stats['total']; ?></p><p class="admin-stat-meta">Toutes les demandes</p></article>
  <article class="admin-stat-card"><div class="admin-stat-top"><div><p class="admin-stat-label">Nouvelles</p></div><div class="admin-stat-icon amber"><i class="fa-solid fa-bell"></i></div></div><p class="admin-stat-value"><?php echo (int)$stats['new']; ?></p><p class="admin-stat-meta">À traiter</p></article>
  <article class="admin-stat-card"><div class="admin-stat-top"><div><p class="admin-stat-label">En suivi</p></div><div class="admin-stat-icon blue"><i class="fa-solid fa-headset"></i></div></div><p class="admin-stat-value"><?php echo (int)$stats['processing']; ?></p><p class="admin-stat-meta">Contacté / devis / en cours</p></article>
  <article class="admin-stat-card"><div class="admin-stat-top"><div><p class="admin-stat-label">Clôturées</p></div><div class="admin-stat-icon green"><i class="fa-solid fa-circle-check"></i></div></div><p class="admin-stat-value"><?php echo (int)$stats['closed']; ?></p><p class="admin-stat-meta">Expédié / clôturé / annulé</p></article>
</section>

<section class="admin-card">
  <div class="admin-card-head">
    <div>
      <h3>Liste des commandes</h3>
      <p><?php echo (int)$orders['total']; ?> résultat(s)<?php echo $q !== '' ? ' pour "' . e($q) . '"' : ''; ?>.</p>
    </div>
  </div>
  <div class="admin-card-body">
    <form method="get" class="admin-form" style="margin-bottom:14px;">
      <div class="admin-form-grid two">
        <div class="admin-field">
          <label for="q">Recherche</label>
          <input type="text" id="q" name="q" value="<?php echo e($q); ?>" placeholder="Nom, téléphone, pièce, marque, référence...">
        </div>
        <div class="admin-field">
          <label for="status">Statut</label>
          <select id="status" name="status">
            <option value="">Tous les statuts</option>
            <?php foreach (tm_order_status_options() as $value => $label): ?>
              <option value="<?php echo e($value); ?>" <?php echo $status === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary"><i class="fa-solid fa-filter"></i><span>Filtrer</span></button>
        <a class="admin-btn admin-btn-ghost" href="orders.php"><i class="fa-solid fa-rotate-left"></i><span>Réinitialiser</span></a>
      </div>
    </form>

    <?php if (!$dbReady): ?>
      <div class="admin-empty"><i class="fa-solid fa-database"></i><p>Base non prête. Les commandes apparaîtront ici après import du schéma SQL.</p></div>
    <?php elseif (empty($orders['items'])): ?>
      <div class="admin-empty"><i class="fa-solid fa-inbox"></i><p>Aucune commande trouvée.</p></div>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Client</th>
              <th>Demande</th>
              <th>Statut</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders['items'] as $order): ?>
              <?php $st = (string)($order['status'] ?? 'new'); ?>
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
                    <span><?php echo e((string)($order['phone'] ?: ($order['email'] ?: 'Sans contact'))); ?></span>
                  </div>
                </td>
                <td>
                  <div class="cell-main">
                    <strong><?php echo e((string)($order['part_name'] ?: '-')); ?></strong>
                    <span><?php echo e(trim((string)($order['truck_brand'] ?? '') . ' ' . (string)($order['truck_model'] ?? '')) ?: 'Marque/modèle non précisé'); ?></span>
                  </div>
                </td>
                <td><span class="badge <?php echo e(tm_status_badge_class($st)); ?>"><?php echo e(tm_status_label($st)); ?></span></td>
                <td><?php echo e(tm_format_datetime(isset($order['created_at']) ? (string)$order['created_at'] : null)); ?></td>
                <td>
                  <div class="admin-table-actions">
                    <a class="admin-btn admin-btn-secondary admin-btn-sm" href="order_view.php?id=<?php echo (int)$order['id']; ?>">
                      <i class="fa-solid fa-eye"></i><span>Voir</span>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($orders['pages'] > 1): ?>
        <div class="admin-form-actions" style="margin-top:14px; justify-content:space-between;">
          <div class="admin-muted" style="font-size:.85rem;">Page <?php echo (int)$orders['page']; ?> / <?php echo (int)$orders['pages']; ?></div>
          <div class="admin-form-actions">
            <?php if ($orders['page'] > 1): ?>
              <a class="admin-btn admin-btn-ghost admin-btn-sm" href="<?php echo e(tm_orders_query(['page' => $orders['page'] - 1])); ?>"><i class="fa-solid fa-chevron-left"></i><span>Précédent</span></a>
            <?php endif; ?>
            <?php if ($orders['page'] < $orders['pages']): ?>
              <a class="admin-btn admin-btn-ghost admin-btn-sm" href="<?php echo e(tm_orders_query(['page' => $orders['page'] + 1])); ?>"><span>Suivant</span><i class="fa-solid fa-chevron-right"></i></a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
