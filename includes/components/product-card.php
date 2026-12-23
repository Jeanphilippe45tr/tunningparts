<?php
$product = $product ?? null;
$index = $index ?? 0;
if (!$product) { return; }
$brandSlug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $product['brand'] ?? '')));
$categorySlug = $product['category_slug'] ?? strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $product['category'] ?? '')));
$searchHaystack = strtolower(($product['name'] ?? '') . ' ' . ($product['brand'] ?? '') . ' ' . ($product['category'] ?? '') . ' ' . ($product['ref'] ?? ''));
$productLink = 'produit.php?slug=' . urlencode((string)($product['slug'] ?? ''));
$image = (string)($product['image'] ?? '');
if ($image === '') {
    $image = 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80';
}
?>
<article class="product-card reveal" 
  data-brand="<?php echo htmlspecialchars($brandSlug, ENT_QUOTES, 'UTF-8'); ?>"
  data-category="<?php echo htmlspecialchars($categorySlug, ENT_QUOTES, 'UTF-8'); ?>"
  data-search="<?php echo htmlspecialchars($searchHaystack, ENT_QUOTES, 'UTF-8'); ?>"
  style="--delay: <?php echo htmlspecialchars((string)($index * 0.08), ENT_QUOTES, 'UTF-8'); ?>s;">
  <div class="product-media">
    <a class="product-media-link" href="<?php echo htmlspecialchars($productLink, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Voir <?php echo htmlspecialchars($product['name'] ?? 'le produit', ENT_QUOTES, 'UTF-8'); ?>">
      <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string)($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
      <div class="product-media-overlay"></div>
    </a>
    <span class="product-badge"><?php echo htmlspecialchars((string)($product['badge'] ?? 'Disponible'), ENT_QUOTES, 'UTF-8'); ?></span>
    <button class="product-quick" data-product="<?php echo htmlspecialchars((string)($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" data-brand="<?php echo htmlspecialchars((string)($product['brand'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Demander ce produit sur WhatsApp">
      <i class="fa-brands fa-whatsapp"></i>
    </button>
  </div>
  <div class="product-body">
    <div class="product-meta">
      <span class="product-brand"><?php echo htmlspecialchars((string)($product['brand'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
      <span class="product-category"><?php echo htmlspecialchars((string)($product['category'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
    <h3 class="product-name">
      <a class="product-name-link" href="<?php echo htmlspecialchars($productLink, ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo htmlspecialchars((string)($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
      </a>
    </h3>
    <?php if (!empty($product['ref'])): ?>
      <p class="product-ref">Réf : <?php echo htmlspecialchars((string)$product['ref'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <div class="product-footer">
      <span class="product-price">Prix sur demande</span>
      <a class="product-cta" href="<?php echo htmlspecialchars($productLink, ENT_QUOTES, 'UTF-8'); ?>">
        Voir la pièce <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</article>
