<?php
$product = $product ?? [];
$productName = $product['name'] ?? 'Produit';
$brand = $product['brand'] ?? '';
$category = $product['category'] ?? '';
?>
  <!-- Product Hero -->
  <section class="page-hero page-hero-product">
    <div class="page-hero-bg">
      <div class="page-hero-bg-image product-hero-bg-image" style="background-image: url('<?php echo htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>');"></div>
      <div class="page-hero-overlay"></div>
      <div class="hero-grid-lines"></div>
    </div>
    <div class="container page-hero-inner">
      <div class="page-hero-copy">
        <p class="eyebrow hero-eyebrow"><span class="eyebrow-line"></span>Fiche produit</p>
        <div class="breadcrumb">
          <a href="index.php">Accueil</a>
          <span>/</span>
          <a href="catalogue.php">Catalogue</a>
          <span>/</span>
          <span class="current"><?php echo htmlspecialchars($productName, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <h1 class="page-hero-title"><?php echo htmlspecialchars($productName, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="page-hero-lead"><?php echo htmlspecialchars($product['short_description'] ?? 'Pièce détachée poids lourd disponible sur demande.', ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="page-hero-meta">
          <?php if ($brand): ?><div class="meta-pill"><i class="fa-solid fa-truck"></i><span><?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?></span></div><?php endif; ?>
          <?php if ($category): ?><div class="meta-pill"><i class="fa-solid fa-tag"></i><span><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></span></div><?php endif; ?>
          <div class="meta-pill"><i class="fa-solid fa-box"></i><span><?php echo htmlspecialchars($product['availability'] ?? 'Sur demande', ENT_QUOTES, 'UTF-8'); ?></span></div>
        </div>
      </div>
    </div>
  </section>
