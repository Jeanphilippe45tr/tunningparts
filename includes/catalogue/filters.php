<?php
$selectedBrand = $selectedBrand ?? '';
$selectedCategory = $selectedCategory ?? '';
$searchQuery = $searchQuery ?? '';
$totalProducts = $totalProducts ?? 0;
?>
  <!-- Catalogue Filters -->
  <section class="catalogue-filters" id="catalogue-filters">
    <div class="container">
      <div class="filters-bar reveal">
        <div class="filters-bar-top">
          <div class="filters-title-wrap">
            <p class="eyebrow"><span class="eyebrow-line"></span>Filtrer</p>
            <h2 class="filters-title">Affinez votre recherche</h2>
          </div>
          <div class="filters-count">
            <span class="filters-count-number" id="resultsCount"><?php echo (int)$totalProducts; ?></span>
            <span class="filters-count-label">pièce(s) trouvée(s)</span>
          </div>
        </div>

        <form class="filters-form" id="catalogueFilterForm" method="get" action="catalogue.php">
          <div class="filter-field filter-field-search">
            <label for="q">Recherche</label>
            <div class="input-icon-wrap">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Référence, nom de pièce...">
            </div>
          </div>

          <div class="filter-field">
            <label for="brand">Marque</label>
            <select id="brand" name="brand">
              <option value="">Toutes les marques</option>
              <?php foreach ($brandList as $b): ?>
                <option value="<?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (strtolower($selectedBrand) === strtolower($b)) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="filter-field">
            <label for="category">Catégorie</label>
            <select id="category" name="category">
              <option value="">Toutes les catégories</option>
              <?php foreach ($catalogCategories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($selectedCategory === $cat['slug']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-filter">
              <i class="fa-solid fa-sliders"></i>
              <span>Filtrer</span>
            </button>
            <a class="btn btn-ghost btn-filter-reset" href="catalogue.php">
              <span>Réinitialiser</span>
            </a>
          </div>
        </form>
      </div>
    </div>
  </section>
