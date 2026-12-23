<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (tm_is_admin_logged_in()) {
    tm_redirect('index.php');
}

$error = tm_flash('error');
$success = tm_flash('success');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion Admin | T&M Tunning Parts</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-login-body">
  <div class="admin-login-wrap">
    <div class="admin-login-card">
      <div class="admin-login-brand">
        <div class="admin-login-mark">T<span>&amp;</span>M</div>
        <p class="admin-login-name">Tunning <em>Parts</em></p>
      </div>

      <div class="admin-login-head">
        <p class="admin-kicker">Espace administrateur</p>
        <h1>Connexion</h1>
        <p>Connectez-vous pour gérer les commandes, produits et réglages du site.</p>
      </div>

      <?php if ($success): ?>
        <div class="admin-alert admin-alert-success"><i class="fa-solid fa-circle-check"></i><span><?php echo e($success); ?></span></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="admin-alert admin-alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?php echo e($error); ?></span></div>
      <?php endif; ?>

      <form class="admin-form" method="post" action="actions/login_action.php" autocomplete="off">
        <?php echo tm_csrf_field(); ?>
        <div class="admin-field">
          <label for="username">Nom d'utilisateur</label>
          <input type="text" id="username" name="username" required placeholder="Votre identifiant" autofocus>
        </div>
        <div class="admin-field">
          <label for="password">Mot de passe</label>
          <div class="admin-password-wrap">
            <input type="password" id="password" name="password" required placeholder="Votre mot de passe">
            <button type="button" class="admin-password-toggle" id="togglePassword" aria-label="Afficher le mot de passe">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary admin-btn-full">
          <i class="fa-solid fa-right-to-bracket"></i>
          <span>Se connecter</span>
        </button>
      </form>

      <div class="admin-login-foot">
        <a href="../index.php"><i class="fa-solid fa-arrow-left"></i> Retour au site</a>
      </div>
    </div>
    <p class="admin-login-note">© <?php echo date('Y'); ?> T&amp;M Tunning Parts</p>
  </div>

  <script>
    (function () {
      const btn = document.getElementById('togglePassword');
      const input = document.getElementById('password');
      if (!btn || !input) return;
      btn.addEventListener('click', function () {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.innerHTML = isHidden ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
      });
    })();
  </script>
</body>
</html>
