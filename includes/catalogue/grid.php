<?php
$filteredProducts = $filteredProducts ?? [];
?>
  <!-- Catalogue Grid -->
  <section class="section section-catalogue-page" id="catalogue-produits">
    <div class="container">
      <div class="section-head section-head-row">
        <div>
          <p class="eyebrow"><span class="eyebrow-line"></span>Nos références</p>
          <h2 class="section-title">Pièces disponibles <span class="text-accent">sur demande</span>.</h2>
          <p class="section-lead">Chaque demande est traitée rapidement sur WhatsApp. Envoyez la référence, le modèle de camion et la quantité souhaitée.</p>
        </div>
      </div>

      <div class="products-grid catalogue-products-grid" id="catalogueProductsGrid">
        <?php if (count($filteredProducts) > 0): ?>
          <?php foreach ($filteredProducts as $index => $product): ?>
            <?php include __DIR__ . '/../components/product-card.php'; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="catalogue-empty<?php echo count($filteredProducts) === 0 ? ' is-visible' : ''; ?>" id="catalogueEmpty">
        <div class="catalogue-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>Aucune pièce trouvée</h3>
        <p>Essayez d'élargir votre recherche ou contactez-nous directement sur WhatsApp avec votre besoin.</p>
        <a class="btn btn-primary" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour, je ne trouve pas ma pièce sur le catalogue. Pouvez-vous m'aider ?"); ?>" target="_blank" rel="noopener">
          <i class="fa-brands fa-whatsapp"></i>
          <span>Demander de l'aide</span>
        </a>
      </div>
    </div>
  </section>
