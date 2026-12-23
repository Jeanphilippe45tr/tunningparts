<?php
declare(strict_types=1);

$adminPageTitle = 'Détail commande';
$currentAdminPage = 'orders';
require_once __DIR__ . '/includes/layout_top.php';
require_once __DIR__ . '/../includes/lib/orders.php';

$id = (int)tm_get('id', '0');
$order = $id > 0 ? tm_get_order($id) : null;

if (!$order) {
    ?>
    <div class="admin-page-head">
      <div>
        <p class="admin-kicker">Commandes</p>
        <h2>Commande introuvable</h2>
        <p>Cette demande n'existe pas ou la base n'est pas disponible.</p>
      </div>
      <div class="admin-page-actions">
        <a class="admin-btn admin-btn-secondary" href="orders.php"><i class="fa-solid fa-arrow-left"></i><span>Retour</span></a>
      </div>
    </div>
    <div class="admin-card"><div class="admin-card-body"><div class="admin-empty"><i class="fa-solid fa-circle-exclamation"></i><p>Impossible d'afficher cette commande.</p></div></div></div>
    <?php
    require_once __DIR__ . '/includes/layout_bottom.php';
    exit;
}

$status = (string)($order['status'] ?? 'new');
$waMessage = "Bonjour " . trim((string)($order['customer_name'] ?? '')) . ",\n\n"
    . "Nous revenons vers vous concernant votre demande " . (string)($order['order_number'] ?? '') . " chez T&M Tunning Parts.\n"
    . "Pièce: " . (string)($order['part_name'] ?? '') . "\n"
    . "Marque: " . (string)($order['truck_brand'] ?? '') . "\n\n";
$waPhone = preg_replace('/\D+/', '', (string)($order['phone'] ?? '')) ?: '';
$waLink = $waPhone !== '' ? ('https://wa.me/' . $waPhone . '?text=' . rawurlencode($waMessage)) : tm_whatsapp_link($waMessage);
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Commandes</p>
    <h2><?php echo e((string)($order['order_number'] ?: ('Commande #' . $order['id']))); ?></h2>
    <p>Reçue le <?php echo e(tm_format_datetime(isset($order['created_at']) ? (string)$order['created_at'] : null)); ?> via <?php echo e((string)($order['source_page'] ?: 'website')); ?>.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="orders.php"><i class="fa-solid fa-arrow-left"></i><span>Retour liste</span></a>
    <a class="admin-btn admin-btn-primary" href="<?php echo e($waLink); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i><span>Contacter</span></a>
  </div>
</div>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Détails de la demande</h3>
        <p>Informations envoyées par le client depuis le site.</p>
      </div>
      <span class="badge <?php echo e(tm_status_badge_class($status)); ?>"><?php echo e(tm_status_label($status)); ?></span>
    </div>
    <div class="admin-card-body">
      <div class="admin-form-grid two">
        <div class="admin-field"><label>Nom client</label><input type="text" value="<?php echo e((string)($order['customer_name'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Téléphone</label><input type="text" value="<?php echo e((string)($order['phone'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Email</label><input type="text" value="<?php echo e((string)($order['email'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Pays</label><input type="text" value="<?php echo e((string)($order['country'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Marque camion</label><input type="text" value="<?php echo e((string)($order['truck_brand'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Modèle / Année</label><input type="text" value="<?php echo e((string)($order['truck_model'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Pièce demandée</label><input type="text" value="<?php echo e((string)($order['part_name'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Référence pièce</label><input type="text" value="<?php echo e((string)($order['part_reference'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Quantité</label><input type="text" value="<?php echo e((string)($order['quantity'] ?? '')); ?>" readonly></div>
        <div class="admin-field"><label>Source</label><input type="text" value="<?php echo e((string)($order['source_page'] ?? '')); ?>" readonly></div>
      </div>
      <div class="admin-field" style="margin-top:14px;">
        <label>Message / détails</label>
        <textarea readonly><?php echo e((string)($order['message'] ?? '')); ?></textarea>
      </div>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Suivi admin</h3>
        <p>Mettre à jour le statut et ajouter une note interne.</p>
      </div>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/order_update.php" class="admin-form">
        <?php echo tm_csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
        <div class="admin-field">
          <label for="status">Statut</label>
          <select id="status" name="status">
            <?php foreach (tm_order_status_options() as $value => $label): ?>
              <option value="<?php echo e($value); ?>" <?php echo $status === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="admin-field">
          <label for="admin_note">Note interne</label>
          <textarea id="admin_note" name="admin_note" placeholder="Ex: client contacté sur WhatsApp, devis envoyé, en attente référence..."><?php echo e((string)($order['admin_note'] ?? '')); ?></textarea>
          <p class="admin-help">Visible uniquement dans l'admin.</p>
        </div>
        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fa-solid fa-floppy-disk"></i><span>Enregistrer</span></button>
        </div>
      </form>

      <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--line); display:grid; gap:10px;">
        <div class="admin-muted" style="font-size:.82rem;">Créée: <?php echo e(tm_format_datetime(isset($order['created_at']) ? (string)$order['created_at'] : null)); ?></div>
        <div class="admin-muted" style="font-size:.82rem;">Mise à jour: <?php echo e(tm_format_datetime(isset($order['updated_at']) ? (string)$order['updated_at'] : null)); ?></div>
      </div>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
