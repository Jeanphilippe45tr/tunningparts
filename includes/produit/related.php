<?php
$relatedProducts = $relatedProducts ?? [];
if (empty($relatedProducts)) { return; }
?>
  <!-- Related Products -->
  <section class="section section-products product-related-section">
    <div class="container">
      <div class="section-head section-head-row">
        <div>
          <p class="eyebrow"><span class="eyebrow-line"></span>Produits similaires</p>
          <h2 class="section-title">Vous pourriez aussi <span class="text-accent">avoir besoin</span>.</h2>
          <p class="section-lead">D'autres pièces de la même catégorie ou de la même marque.</p>
        </div>
        <a class="btn btn-outline" href="catalogue.php"><span>Tout le catalogue</span><i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="products-grid">
        <?php foreach ($relatedProducts as $index => $product): ?>
          <?php include __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
