<?php
declare(strict_types=1);

$adminPageTitle = 'Produits';
$currentAdminPage = 'products';
require_once __DIR__ . '/includes/layout_top.php';
require_once __DIR__ . '/../includes/lib/products.php';
require_once __DIR__ . '/../includes/lib/categories.php';
require_once __DIR__ . '/../includes/lib/brands.php';

$productsReady = tm_products_table_ready();
$imagesReady = tm_product_images_table_ready();
$categoriesReady = tm_categories_table_ready();
$brandsReady = tm_brands_table_ready();

$editId = (int)tm_get('edit', '0');
$editProduct = ($productsReady && $editId > 0) ? tm_product_get($editId) : null;
$editImages = ($editProduct && $imagesReady) ? tm_product_images((int)$editProduct['id']) : [];

$products = $productsReady ? tm_products_all(false) : [];
$categories = $categoriesReady ? tm_categories_all(false) : [];
$brands = $brandsReady ? tm_brands_all(false) : [];

$stockOptions = [
    'in_stock' => 'En stock',
    'on_order' => 'Sur commande',
    'out_of_stock' => 'Indisponible',
];
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Catalogue</p>
    <h2>Produits</h2>
    <p>Ajoutez, modifiez, supprimez les produits et gérez plusieurs images par produit.</p>
  </div>
  <div class="admin-page-actions">
    <?php if ($editProduct): ?>
      <a class="admin-btn admin-btn-secondary" href="products.php"><i class="fa-solid fa-plus"></i><span>Nouveau produit</span></a>
    <?php endif; ?>
  </div>
</div>

<?php if (!$productsReady): ?>
  <div class="admin-alert admin-alert-error"><i class="fa-solid fa-triangle-exclamation"></i><span>Table <strong>products</strong> indisponible. Importez <code>database/backend_schema.sql</code> dans phpMyAdmin.</span></div>
<?php elseif (!$imagesReady): ?>
  <div class="admin-alert admin-alert-warning"><i class="fa-solid fa-triangle-exclamation"></i><span>Table <strong>product_images</strong> indisponible. Le produit pourra être enregistré, mais la gestion multi-images sera limitée.</span></div>
<?php endif; ?>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3><?php echo $editProduct ? 'Modifier le produit' : 'Ajouter un produit'; ?></h3>
        <p><?php echo $editProduct ? 'Mettez à jour les informations du produit et ses images.' : 'Créez un nouveau produit pour le catalogue public.'; ?></p>
      </div>
      <?php if ($editProduct): ?>
        <span class="badge <?php echo !empty($editProduct['is_active']) ? 'badge-success' : 'badge-muted'; ?>"><?php echo !empty($editProduct['is_active']) ? 'Actif' : 'Inactif'; ?></span>
      <?php endif; ?>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/product_save.php" enctype="multipart/form-data" class="admin-form">
        <?php echo tm_csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)($editProduct['id'] ?? 0); ?>">

        <div class="admin-field">
          <label for="name">Nom du produit *</label>
          <input type="text" id="name" name="name" required maxlength="180" value="<?php echo e((string)($editProduct['name'] ?? '')); ?>" placeholder="Ex: Phare LED Scania Série R">
        </div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id">
              <option value="0">-- Sélectionner --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int)$cat['id']; ?>" <?php echo ((int)($editProduct['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : ''; ?>>
                  <?php echo e((string)$cat['name']); ?><?php echo empty($cat['is_active']) ? ' (inactive)' : ''; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="admin-field">
            <label for="brand_id">Marque (liste)</label>
            <select id="brand_id" name="brand_id">
              <option value="0">-- Sélectionner --</option>
              <?php foreach ($brands as $brand): ?>
                <option value="<?php echo (int)$brand['id']; ?>" <?php echo ((int)($editProduct['brand_id'] ?? 0) === (int)$brand['id']) ? 'selected' : ''; ?>>
                  <?php echo e((string)$brand['name']); ?><?php echo empty($brand['is_active']) ? ' (inactive)' : ''; ?>
                </option>
              <?php endforeach; ?>
            </select>
            <p class="admin-help">Si la marque n’est pas dans la liste, utilisez le champ texte ci-dessous.</p>
          </div>
        </div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="brand_name">Marque (texte libre)</label>
            <input type="text" id="brand_name" name="brand_name" maxlength="100" value="<?php echo e((string)($editProduct['brand_name'] ?? '')); ?>" placeholder="Ex: Scania">
          </div>
          <div class="admin-field">
            <label for="reference">Référence</label>
            <input type="text" id="reference" name="reference" maxlength="100" value="<?php echo e((string)($editProduct['reference'] ?? '')); ?>" placeholder="Ex: TM-SCA-PL-001">
          </div>
        </div>

        <div class="admin-field">
          <label for="short_description">Description courte</label>
          <textarea id="short_description" name="short_description" placeholder="Résumé court affiché sur les cartes/catalogue..."><?php echo e((string)($editProduct['short_description'] ?? '')); ?></textarea>
        </div>

        <div class="admin-field">
          <label for="description">Description complète</label>
          <textarea id="description" name="description" placeholder="Description détaillée du produit..."><?php echo e((string)($editProduct['description'] ?? '')); ?></textarea>
        </div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="stock_status">Disponibilité</label>
            <select id="stock_status" name="stock_status">
              <?php $currentStock = (string)($editProduct['stock_status'] ?? 'in_stock'); ?>
              <?php foreach ($stockOptions as $value => $label): ?>
                <option value="<?php echo e($value); ?>" <?php echo $currentStock === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="admin-field">
            <label for="images">Images produit (plusieurs possibles)</label>
            <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
            <p class="admin-help">Vous pouvez sélectionner plusieurs images. La première deviendra principale si aucune image principale n’existe.</p>
          </div>
        </div>

        <div class="admin-form-grid">
          <label class="admin-check">
            <input type="checkbox" name="is_featured" value="1" <?php echo !empty($editProduct['is_featured']) ? 'checked' : ''; ?>>
            <span>Produit mis en avant (badge Populaire)</span>
          </label>
          <label class="admin-check">
            <input type="checkbox" name="is_active" value="1" <?php echo (!$editProduct || !empty($editProduct['is_active'])) ? 'checked' : ''; ?>>
            <span>Produit actif (visible sur le site)</span>
          </label>
        </div>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary" <?php echo !$productsReady ? 'disabled' : ''; ?>>
            <i class="fa-solid fa-floppy-disk"></i>
            <span><?php echo $editProduct ? 'Enregistrer les modifications' : 'Créer le produit'; ?></span>
          </button>
          <?php if ($editProduct): ?>
            <a class="admin-btn admin-btn-ghost" href="products.php">Annuler</a>
          <?php endif; ?>
        </div>
      </form>

      <?php if ($editProduct): ?>
        <hr style="border:0;border-top:1px solid var(--line);margin:18px 0;">
        <div class="admin-field" style="margin-bottom:10px;">
          <label>Images du produit</label>
          <p class="admin-help">Définissez une image principale ou supprimez des images.</p>
        </div>
        <?php if (!$imagesReady): ?>
          <div class="admin-empty" style="padding:12px 0;"><i class="fa-solid fa-images"></i><p>Table product_images indisponible.</p></div>
        <?php elseif (empty($editImages)): ?>
          <div class="admin-empty" style="padding:12px 0;"><i class="fa-solid fa-images"></i><p>Aucune image pour ce produit.</p></div>
        <?php else: ?>
          <div class="admin-image-grid">
            <?php foreach ($editImages as $img): ?>
              <div class="admin-image-tile">
                <div class="admin-image-preview" style="margin-bottom:10px;">
                  <img src="../<?php echo e(ltrim((string)$img['image_path'], '/')); ?>" alt="Image produit">
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;justify-content:space-between;">
                  <div>
                    <?php if (!empty($img['is_primary'])): ?>
                      <span class="badge badge-success">Principale</span>
                    <?php else: ?>
                      <span class="badge badge-muted">Secondaire</span>
                    <?php endif; ?>
                  </div>
                  <div class="admin-table-actions">
                    <?php if (empty($img['is_primary'])): ?>
                      <form method="post" action="actions/product_image_primary.php">
                        <?php echo tm_csrf_field(); ?>
                        <input type="hidden" name="image_id" value="<?php echo (int)$img['id']; ?>">
                        <input type="hidden" name="product_id" value="<?php echo (int)$editProduct['id']; ?>">
                        <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fa-solid fa-star"></i><span>Principale</span></button>
                      </form>
                    <?php endif; ?>
                    <form method="post" action="actions/product_image_delete.php" data-confirm="Supprimer cette image ?">
                      <?php echo tm_csrf_field(); ?>
                      <input type="hidden" name="image_id" value="<?php echo (int)$img['id']; ?>">
                      <input type="hidden" name="product_id" value="<?php echo (int)$editProduct['id']; ?>">
                      <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm"><i class="fa-solid fa-trash"></i><span>Supprimer</span></button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Liste des produits</h3>
        <p><?php echo count($products); ?> produit(s)</p>
      </div>
    </div>
    <div class="admin-card-body">
      <?php if (!$productsReady): ?>
        <div class="admin-empty"><i class="fa-solid fa-database"></i><p>Base non prête.</p></div>
      <?php elseif (empty($products)): ?>
        <div class="admin-empty"><i class="fa-solid fa-box-open"></i><p>Aucun produit pour le moment.</p></div>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Marque / Catégorie</th>
                <th>Images</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <?php
                  $brandLabel = trim((string)($p['brand_name'] ?: ($p['brand_name_join'] ?? '')));
                  $catLabel = trim((string)($p['category_name'] ?? ''));
                  $thumb = (string)($p['image_path'] ?? '');
                ?>
                <tr>
                  <td>
                    <div class="admin-table-item">
                      <div class="admin-table-thumb">
                        <?php if ($thumb !== ''): ?>
                          <img src="../<?php echo e(ltrim($thumb, '/')); ?>" alt="<?php echo e((string)$p['name']); ?>">
                        <?php else: ?>
                          <span class="admin-table-thumb-fallback"><i class="fa-solid fa-image"></i></span>
                        <?php endif; ?>
                      </div>
                      <div class="cell-main">
                        <strong><?php echo e((string)$p['name']); ?></strong>
                        <span><?php echo e((string)($p['reference'] ?? 'Sans référence')); ?></span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="cell-main">
                      <strong><?php echo e($brandLabel !== '' ? $brandLabel : '-'); ?></strong>
                      <span><?php echo e($catLabel !== '' ? $catLabel : '-'); ?></span>
                    </div>
                  </td>
                  <td><?php echo (int)($p['images_count'] ?? 0); ?></td>
                  <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                      <?php if (!empty($p['is_active'])): ?><span class="badge badge-success">Actif</span><?php else: ?><span class="badge badge-muted">Inactif</span><?php endif; ?>
                      <?php if (!empty($p['is_featured'])): ?><span class="badge badge-info">Mis en avant</span><?php endif; ?>
                    </div>
                  </td>
                  <td>
                    <div class="admin-table-actions">
                      <a class="admin-btn admin-btn-secondary admin-btn-sm" href="products.php?edit=<?php echo (int)$p['id']; ?>"><i class="fa-solid fa-pen"></i><span>Modifier</span></a>
                      <form method="post" action="actions/product_delete.php" onsubmit="return confirm('Supprimer ce produit ? Les images associées seront supprimées.');">
                        <?php echo tm_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                        <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm"><i class="fa-solid fa-trash"></i><span>Supprimer</span></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
