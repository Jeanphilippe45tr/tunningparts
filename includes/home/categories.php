<?php
$categories = $categories ?? [];
?>
  <!-- Categories / Catalogue -->
  <section class="section section-catalogue" id="catalogue">
    <div class="container">
      <div class="section-head section-head-row">
        <div>
          <p class="eyebrow"><span class="eyebrow-line"></span>Notre catalogue</p>
          <h2 class="section-title">Des pièces faites pour <span class="text-accent">rouler loin</span>.</h2>
          <p class="section-lead">Un large choix de pièces détachées pour camions, sélectionnées pour leur fiabilité et leur performance.</p>
        </div>
        <a class="btn btn-outline" href="catalogue.php">
          <span>Voir tout le catalogue</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="catalogue-grid">
        <?php foreach ($categories as $index => $cat): ?>
          <?php include __DIR__ . '/../components/category-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
