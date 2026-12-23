<?php
$brandsCount = isset($brandsData) && is_array($brandsData) ? count($brandsData) : 0;
?>
  <!-- Brands Hero -->
  <section class="page-hero page-hero-brands">
    <div class="page-hero-bg">
      <div class="page-hero-bg-image brands-hero-bg-image"></div>
      <div class="page-hero-overlay"></div>
      <div class="hero-grid-lines"></div>
    </div>
    <div class="container page-hero-inner">
      <div class="page-hero-copy">
        <p class="eyebrow hero-eyebrow"><span class="eyebrow-line"></span>Marques supportées</p>
        <h1 class="page-hero-title">Les grandes marques, <span class="text-accent">une seule adresse</span>.</h1>
        <p class="page-hero-lead">T&M Tunning Parts vous accompagne pour vos pièces détachées poids lourds : <strong>Scania, Volvo, Mercedes, MAN, DAF, Renault Trucks</strong> et plus. Demandez la bonne référence en quelques clics via WhatsApp.</p>
        <div class="page-hero-meta">
          <div class="meta-pill"><i class="fa-solid fa-truck"></i><span><?php echo (int)$brandsCount; ?> marques principales</span></div>
          <div class="meta-pill"><i class="fa-solid fa-globe"></i><span>Expédition toute l'Europe</span></div>
          <div class="meta-pill"><i class="fa-brands fa-whatsapp"></i><span>Devis rapide sur WhatsApp</span></div>
        </div>
      </div>
    </div>
  </section>