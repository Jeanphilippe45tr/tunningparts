<?php
$totalAll = isset($catalogProducts) ? count($catalogProducts) : 0;
?>
  <!-- Catalogue Hero -->
  <section class="page-hero page-hero-catalogue">
    <div class="page-hero-bg">
      <div class="page-hero-bg-image"></div>
      <div class="page-hero-overlay"></div>
      <div class="hero-grid-lines"></div>
    </div>
    <div class="container page-hero-inner">
      <div class="page-hero-copy">
        <p class="eyebrow hero-eyebrow"><span class="eyebrow-line"></span>Catalogue</p>
        <h1 class="page-hero-title">Trouvez la pièce <span class="text-accent">qu'il vous faut</span>.</h1>
        <p class="page-hero-lead">Pièces détachées pour <strong>Scania, Volvo, Mercedes, MAN, DAF, Renault Trucks</strong> et plus. Filtrez par marque ou catégorie et demandez votre devis directement sur WhatsApp.</p>
        <div class="page-hero-meta">
          <div class="meta-pill"><i class="fa-solid fa-boxes-stacked"></i><span><?php echo (int)$totalAll; ?> références affichées</span></div>
          <div class="meta-pill"><i class="fa-solid fa-truck-fast"></i><span>Expédition toute l'Europe</span></div>
          <div class="meta-pill"><i class="fa-brands fa-whatsapp"></i><span>Réponse rapide</span></div>
        </div>
      </div>
    </div>
  </section>
