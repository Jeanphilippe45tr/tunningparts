  <!-- Brands strip -->
  <section class="brands-strip" id="marques" aria-label="Marques disponibles">
    <div class="container">
      <p class="strip-label">Compatible avec les plus grandes marques</p>
    </div>
    <div class="marquee">
      <div class="marquee-track">
        <?php foreach (array_merge($brandList, $brandList) as $brand): ?>
          <div class="marquee-item">
            <span class="marquee-dot"></span>
            <span class="marquee-brand"><?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>