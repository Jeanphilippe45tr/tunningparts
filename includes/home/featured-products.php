<?php
$featuredProducts = $featuredProducts ?? [];
?>
  <!-- Featured products -->
  <section class="section section-products">
    <div class="container">
      <div class="section-head section-head-center">
        <p class="eyebrow eyebrow-center"><span class="eyebrow-line"></span>Produits phares<span class="eyebrow-line"></span></p>
        <h2 class="section-title">Les pièces les plus <span class="text-accent">demandées</span>.</h2>
        <p class="section-lead">Un aperçu de nos références populaires. Contactez-nous pour la disponibilité, la compatibilité et le tarif.</p>
      </div>

      <div class="products-grid">
        <?php foreach ($featuredProducts as $index => $product): ?>
          <?php include __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="section-cta-center">
        <a class="btn btn-outline" href="catalogue.php"><span>Voir tout le catalogue</span><i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>