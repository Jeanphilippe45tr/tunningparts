<?php
$brand = $brand ?? null;
$index = $index ?? 0;
if (!$brand) {
    return;
}
$brandName = (string)($brand['name'] ?? '');
$brandSlug = (string)($brand['slug'] ?? strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $brandName), '-')));
$brandImage = trim((string)($brand['image'] ?? ''));
if ($brandImage === '') {
    $brandImage = 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80';
}
$brandDesc = (string)($brand['description'] ?? '');
?>
<article class="brand-card reveal" style="--delay: <?php echo htmlspecialchars((string)($index * 0.06), ENT_QUOTES, 'UTF-8'); ?>s;">
  <div class="brand-card-media">
    <img src="<?php echo htmlspecialchars($brandImage, ENT_QUOTES, 'UTF-8'); ?>" alt="Pièces détachées <?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <div class="brand-card-media-overlay"></div>
    <div class="brand-card-top">
      <span class="brand-card-badge">Poids lourds</span>
    </div>
    <div class="brand-card-mark">
      <span><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
  </div>
  <div class="brand-card-body">
    <p class="brand-card-kicker">Marque supportée</p>
    <h3 class="brand-card-title"><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="brand-card-desc"><?php echo htmlspecialchars($brandDesc, ENT_QUOTES, 'UTF-8'); ?></p>

    <?php if (!empty($brand['specialties']) && is_array($brand['specialties'])): ?>
      <div class="brand-card-tags">
        <?php foreach (array_slice($brand['specialties'], 0, 4) as $spec): ?>
          <span class="brand-tag"><?php echo htmlspecialchars((string)$spec, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="brand-card-actions">
      <a class="brand-card-link" href="catalogue.php?brand=<?php echo urlencode($brandName); ?>">
        <span>Voir les pièces</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a class="brand-card-wa" href="<?php echo htmlspecialchars((string)($whatsappLink ?? ''), ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour, je cherche une pièce pour camion ' . $brandName . ". Pouvez-vous m'aider ?"); ?>" target="_blank" rel="noopener" aria-label="Demander sur WhatsApp pour <?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
        <i class="fa-brands fa-whatsapp"></i>
      </a>
    </div>
  </div>
</article>
