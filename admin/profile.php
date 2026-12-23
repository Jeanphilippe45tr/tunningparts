<?php
declare(strict_types=1);

$adminPageTitle = 'Mot de passe';
$currentAdminPage = 'profile';
require_once __DIR__ . '/includes/layout_top.php';
$admin = tm_admin_current_user();
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Compte admin</p>
    <h2>Mot de passe</h2>
    <p>Changez le mot de passe du compte administrateur.</p>
  </div>
</div>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Changer le mot de passe</h3>
        <p>Utilisez un mot de passe solide (8 caractères minimum).</p>
      </div>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/password_update.php" class="admin-form">
        <?php echo tm_csrf_field(); ?>

        <div class="admin-field">
          <label for="current_password">Mot de passe actuel</label>
          <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
        </div>

        <div class="admin-field">
          <label for="new_password">Nouveau mot de passe</label>
          <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password">
        </div>

        <div class="admin-field">
          <label for="confirm_password">Confirmer le nouveau mot de passe</label>
          <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password">
        </div>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fa-solid fa-key"></i><span>Mettre à jour le mot de passe</span></button>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Compte</h3>
        <p>Informations du compte connecté.</p>
      </div>
    </div>
    <div class="admin-card-body">
      <div class="admin-kv">
        <div class="admin-kv-row"><span class="admin-kv-key">Utilisateur</span><span class="admin-kv-val"><?php echo e((string)($admin['username'] ?? 'Admin')); ?></span></div>
        <div class="admin-kv-row"><span class="admin-kv-key">Rôle</span><span class="admin-kv-val">Administrateur</span></div>
      </div>
      <p class="admin-help" style="margin-top:14px;">Conseil : après changement de mot de passe, gardez-le dans un endroit sûr.</p>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
