<?php
$brandsData = $brandsData ?? [];
?>
  <!-- Brands Grid -->
  <section class="section brands-page-section">
    <div class="container">
      <div class="section-head section-head-row">
        <div>
          <p class="eyebrow"><span class="eyebrow-line"></span>Nos marques</p>
          <h2 class="section-title">Choisissez votre <span class="text-accent">marque</span>.</h2>
          <p class="section-lead">Sélectionnez une marque pour voir les pièces disponibles dans le catalogue ou contactez-nous directement pour une recherche personnalisée.</p>
        </div>
        <a class="btn btn-outline" href="catalogue.php">
          <span>Voir tout le catalogue</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="brands-grid">
        <?php foreach ($brandsData as $index => $brand): ?>
          <?php include __DIR__ . '/../components/brand-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
