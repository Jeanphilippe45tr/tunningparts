<?php
$cat = $cat ?? null;
$index = $index ?? 0;
if (!$cat) { return; }
$image = (string)($cat['image'] ?? '');
if ($image === '') {
    $image = 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=900&h=700&fit=crop&auto=format&q=80';
}
$tag = (string)($cat['tag'] ?? 'Catégorie');
$icon = (string)($cat['icon'] ?? 'fa-solid fa-truck');
$desc = (string)($cat['desc'] ?? '');
$name = (string)($cat['name'] ?? '');
?>
<article class="category-card reveal" style="--delay: <?php echo htmlspecialchars((string)($index * 0.08), ENT_QUOTES, 'UTF-8'); ?>s;">
  <div class="category-media">
    <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <div class="category-media-overlay"></div>
    <span class="category-tag"><?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
  <div class="category-body">
    <div class="category-icon"><i class="<?php echo htmlspecialchars($icon, ENT_QUOTES, 'UTF-8'); ?>"></i></div>
    <h3 class="category-title"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="category-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></p>
    <a class="category-link" href="<?php echo htmlspecialchars((string)($whatsappLink ?? ''), ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour, je recherche une pièce dans la catégorie : " . $name . "."); ?>" target="_blank" rel="noopener">
      <span>Commander sur WhatsApp</span>
      <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</article>
