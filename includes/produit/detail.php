<?php
$product = $product ?? [];
$gallery = $product['gallery'] ?? [];
if (empty($gallery) && !empty($product['image'])) {
    $gallery = [$product['image']];
}
$mainImage = $gallery[0] ?? ($product['image'] ?? '');
$waMessage = "Bonjour T&M Tunning Parts, je souhaite un devis pour cette pièce : " . ($product['name'] ?? 'Produit') . " (Réf: " . ($product['ref'] ?? 'N/A') . ", Marque: " . ($product['brand'] ?? 'N/A') . "). Pouvez-vous me confirmer la disponibilité, la compatibilité et le prix ?";
$waQuoteLink = ($whatsappLink ?? '') . '?text=' . urlencode($waMessage);
?>
  <!-- Product Detail -->
  <section class="section product-detail-section">
    <div class="container product-detail-grid">
      <div class="product-gallery reveal">
        <div class="product-gallery-main">
          <img id="productMainImage" src="<?php echo htmlspecialchars((string)$mainImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'] ?? 'Produit', ENT_QUOTES, 'UTF-8'); ?>">
          <?php if (!empty($product['badge'])): ?>
            <span class="product-gallery-badge"><?php echo htmlspecialchars((string)$product['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
          <?php endif; ?>
        </div>
        <?php if (count($gallery) > 1): ?>
          <div class="product-thumbs" id="productThumbs">
            <?php foreach ($gallery as $i => $img): ?>
              <button class="product-thumb<?php echo $i === 0 ? ' is-active' : ''; ?>" type="button" data-image="<?php echo htmlspecialchars((string)$img, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Voir image <?php echo $i + 1; ?>">
                <img src="<?php echo htmlspecialchars((string)$img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars(($product['name'] ?? 'Produit') . ' image ' . ($i + 1), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="product-info reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span>Détails de la pièce</p>
        <h2 class="product-info-title"><?php echo htmlspecialchars($product['name'] ?? 'Produit', ENT_QUOTES, 'UTF-8'); ?></h2>

        <div class="product-info-meta">
          <span class="meta-chip"><i class="fa-solid fa-truck"></i> <?php echo htmlspecialchars($product['brand'] ?? 'Marque', ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="meta-chip"><i class="fa-solid fa-layer-group"></i> <?php echo htmlspecialchars($product['category'] ?? 'Catégorie', ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="meta-chip"><i class="fa-solid fa-barcode"></i> Réf : <?php echo htmlspecialchars((string)($product['ref'] ?? 'N/A'), ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <p class="product-info-desc"><?php echo htmlspecialchars((string)($product['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>

        <div class="product-price-box">
          <div>
            <p class="product-price-label">Prix</p>
            <p class="product-price-value">Sur demande</p>
          </div>
          <div class="product-availability">
            <span class="availability-dot"></span>
            <span><?php echo htmlspecialchars($product['availability'] ?? 'Sur demande', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>

        <div class="product-actions">
          <a class="btn btn-primary" href="<?php echo htmlspecialchars($waQuoteLink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Demander un devis WhatsApp</span>
          </a>
          <a class="btn btn-ghost" href="devis.php?piece=<?php echo urlencode((string)($product['name'] ?? '')); ?>&brand=<?php echo urlencode((string)($product['brand'] ?? '')); ?>">
            <i class="fa-solid fa-file-pen"></i>
            <span>Formulaire de devis</span>
          </a>
        </div>

        <div class="product-info-blocks">
          <div class="product-info-block">
            <h3><i class="fa-solid fa-circle-check"></i> Points clés</h3>
            <ul class="product-feature-list">
              <?php foreach (($product['features'] ?? []) as $feature): ?>
                <li><?php echo htmlspecialchars((string)$feature, ENT_QUOTES, 'UTF-8'); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="product-info-block">
            <h3><i class="fa-solid fa-truck-front"></i> Compatibilité (indicative)</h3>
            <div class="compat-tags">
              <?php foreach (($product['compatibility'] ?? []) as $compat): ?>
                <span class="compat-tag"><?php echo htmlspecialchars((string)$compat, ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endforeach; ?>
            </div>
            <p class="compat-note">La compatibilité exacte dépend du modèle, année et configuration. Envoyez-nous votre référence/VIN pour vérification.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
