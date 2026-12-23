<?php
declare(strict_types=1);

$adminPageTitle = 'Réglages du site';
$currentAdminPage = 'settings';
require_once __DIR__ . '/includes/layout_top.php';

$defaults = tm_settings_defaults();
$settings = [
    'site_name' => tm_setting('site_name', $defaults['site_name']),
    'site_tagline' => tm_setting('site_tagline', $defaults['site_tagline']),
    'whatsapp_number' => tm_setting('whatsapp_number', $defaults['whatsapp_number']),
    'whatsapp_number_display' => tm_setting('whatsapp_number_display', $defaults['whatsapp_number_display']),
    'contact_email' => tm_setting('contact_email', $defaults['contact_email']),
    'contact_phone' => tm_setting('contact_phone', $defaults['contact_phone']),
    'shipping_zone' => tm_setting('shipping_zone', $defaults['shipping_zone']),
];
$waPreview = 'https://wa.me/' . (preg_replace('/\D+/', '', $settings['whatsapp_number']) ?: '33768235333');
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Site</p>
    <h2>Réglages</h2>
    <p>Modifiez le numéro WhatsApp et les informations principales affichées sur le site.</p>
  </div>
</div>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Informations du site</h3>
        <p>Ces informations sont utilisées sur le site public (WhatsApp, footer, contact).</p>
      </div>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/settings_save.php" class="admin-form">
        <?php echo tm_csrf_field(); ?>

        <div class="admin-field">
          <label for="site_name">Nom du site</label>
          <input type="text" id="site_name" name="site_name" maxlength="120" value="<?php echo e($settings['site_name']); ?>" required>
        </div>

        <div class="admin-field">
          <label for="site_tagline">Slogan / sous-titre</label>
          <input type="text" id="site_tagline" name="site_tagline" maxlength="180" value="<?php echo e($settings['site_tagline']); ?>">
        </div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="whatsapp_number">Numéro WhatsApp (format international, sans +)</label>
            <input type="text" id="whatsapp_number" name="whatsapp_number" maxlength="30" value="<?php echo e($settings['whatsapp_number']); ?>" placeholder="33768235333" required>
            <p class="admin-help">Exemple: 33768235333 (sera utilisé pour le lien wa.me).</p>
          </div>
          <div class="admin-field">
            <label for="whatsapp_number_display">Numéro WhatsApp (affichage)</label>
            <input type="text" id="whatsapp_number_display" name="whatsapp_number_display" maxlength="50" value="<?php echo e($settings['whatsapp_number_display']); ?>" placeholder="+33 7 68 23 53 33">
          </div>
        </div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="contact_phone">Téléphone affiché</label>
            <input type="text" id="contact_phone" name="contact_phone" maxlength="50" value="<?php echo e($settings['contact_phone']); ?>" placeholder="+33 7 68 23 53 33">
          </div>
          <div class="admin-field">
            <label for="contact_email">Email de contact</label>
            <input type="email" id="contact_email" name="contact_email" maxlength="150" value="<?php echo e($settings['contact_email']); ?>" placeholder="contact@exemple.com">
          </div>
        </div>

        <div class="admin-field">
          <label for="shipping_zone">Zone de livraison / message</label>
          <input type="text" id="shipping_zone" name="shipping_zone" maxlength="120" value="<?php echo e($settings['shipping_zone']); ?>" placeholder="Toute l'Europe">
        </div>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fa-solid fa-floppy-disk"></i><span>Enregistrer les réglages</span></button>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Aperçu rapide</h3>
        <p>Vérifiez le lien WhatsApp après enregistrement.</p>
      </div>
    </div>
    <div class="admin-card-body">
      <div class="admin-kv">
        <div class="admin-kv-row"><span class="admin-kv-key">Nom</span><span class="admin-kv-val"><?php echo e($settings['site_name']); ?></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">WhatsApp (affiché)</span><span class="admin-kv-val"><?php echo e($settings['whatsapp_number_display']); ?></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">WhatsApp (lien)</span><span class="admin-kv-val"><a href="<?php echo e($waPreview); ?>" target="_blank" rel="noopener" style="color:#8dc0ff; text-decoration:underline;"><?php echo e($waPreview); ?></a></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">Téléphone</span><span class="admin-kv-val"><?php echo e($settings['contact_phone'] !== '' ? $settings['contact_phone'] : '-'); ?></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">Email</span><span class="admin-kv-val"><?php echo e($settings['contact_email'] !== '' ? $settings['contact_email'] : '-'); ?></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">Zone livraison</span><span class="admin-kv-val"><?php echo e($settings['shipping_zone'] !== '' ? $settings['shipping_zone'] : '-'); ?></span></div>
      </div>
      <div style="margin-top:14px;">
        <a class="admin-btn admin-btn-secondary" href="<?php echo e($waPreview); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i><span>Tester le lien WhatsApp</span></a>
      </div>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
