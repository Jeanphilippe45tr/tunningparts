<body>
  <!-- Preloader -->
  <div class="preloader" id="preloader">
    <div class="preloader-inner">
      <div class="preloader-logo">T<span>&</span>M</div>
      <div class="preloader-bar"><span></span></div>
      <p class="preloader-text">TUNNING PARTS</p>
    </div>
  </div>

  <!-- Header -->
  <header class="header" id="header">
    <div class="container nav">
      <a class="brand" href="index.php#accueil" aria-label="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> accueil">
        <span class="brand-mark">T<span class="amp">&</span>M</span>
        <span class="brand-name">Tunning <em>Parts</em></span>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="navMenu">
        <span></span><span></span><span></span>
      </button>

      <nav class="nav-menu" id="navMenu">
        <?php foreach ($navLinks as $link): ?>
          <?php $isActive = (isset($activePage) && $activePage === $link['label']); ?>
          <a class="nav-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
      </nav>

      <a class="btn btn-primary btn-nav" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour T&M Tunning Parts, je souhaite des informations sur vos pièces détachées.'); ?>" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp</span>
      </a>
    </div>
  </header>
