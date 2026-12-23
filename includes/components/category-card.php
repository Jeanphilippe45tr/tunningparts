<?php
$cat = $cat ?? null;
$index = $index ?? 0;
if (!$cat) { return; }
?>
<article class="category-card reveal" style="--delay: <?php echo htmlspecialchars((string)($index * 0.08), ENT_QUOTES, 'UTF-8'); ?>s;">
  <div class="category-media">
    <img src="<?php echo htmlspecialchars($cat['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <div class="category-media-overlay"></div>
    <span class="category-tag"><?php echo htmlspecialchars($cat['tag'], ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
  <div class="category-body">
    <div class="category-icon"><i class="<?php echo htmlspecialchars($cat['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></div>
    <h3 class="category-title"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="category-desc"><?php echo htmlspecialchars($cat['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
    <a class="category-link" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour, je recherche une pièce dans la catégorie : " . $cat['name'] . "."); ?>" target="_blank" rel="noopener">
      <span>Commander sur WhatsApp</span>
      <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</article>