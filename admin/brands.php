<?php
declare(strict_types=1);

$adminPageTitle = 'Marques';
$currentAdminPage = 'brands';
require_once __DIR__ . '/includes/layout_top.php';
require_once __DIR__ . '/../includes/lib/brands.php';

$dbReady = tm_brands_table_ready();
$editId = (int)tm_get('edit', '0');
$editBrand = $editId > 0 ? tm_brand_get($editId) : null;
$brands = $dbReady ? tm_brands_all(false) : [];
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Catalogue</p>
    <h2>Marques</h2>
    <p>Ajoutez, modifiez ou supprimez les marques (logo/photo optionnel).</p>
  </div>
  <div class="admin-page-actions">
    <?php if ($editBrand): ?>
      <a class="admin-btn admin-btn-secondary" href="brands.php"><i class="fa-solid fa-plus"></i><span>Nouvelle marque</span></a>
    <?php endif; ?>
  </div>
</div>

<?php if (!$dbReady): ?>
  <div class="admin-alert admin-alert-error"><i class="fa-solid fa-triangle-exclamation"></i><span>Table <strong>brands</strong> indisponible. Importez <code>database/backend_schema.sql</code> dans phpMyAdmin.</span></div>
<?php endif; ?>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3><?php echo $editBrand ? 'Modifier la marque' : 'Ajouter une marque'; ?></h3>
        <p><?php echo $editBrand ? 'Mettez à jour les informations de la marque.' : 'Créez une nouvelle marque pour le catalogue.'; ?></p>
      </div>
      <?php if ($editBrand): ?>
        <span class="badge <?php echo !empty($editBrand['is_active']) ? 'badge-success' : 'badge-muted'; ?>"><?php echo !empty($editBrand['is_active']) ? 'Active' : 'Inactive'; ?></span>
      <?php endif; ?>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/brand_save.php" enctype="multipart/form-data" class="admin-form">
        <?php echo tm_csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)($editBrand['id'] ?? 0); ?>">

        <div class="admin-field">
          <label for="name">Nom de la marque *</label>
          <input type="text" id="name" name="name" required maxlength="100" value="<?php echo e((string)($editBrand['name'] ?? '')); ?>" placeholder="Ex: Scania">
        </div>

        <div class="admin-field">
          <label for="logo">Logo / photo <?php echo $editBrand ? '(laisser vide pour conserver)' : '(optionnel)'; ?></label>
          <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp,image/gif">
          <p class="admin-help">Formats: JPG, PNG, WEBP, GIF. Max 5 Mo.</p>
        </div>

        <?php if (!empty($editBrand['logo_path'])): ?>
          <div class="admin-field">
            <label>Image actuelle</label>
            <div class="admin-image-preview">
              <img src="../<?php echo e(ltrim((string)$editBrand['logo_path'], '/')); ?>" alt="<?php echo e((string)$editBrand['name']); ?>">
            </div>
          </div>
        <?php endif; ?>

        <label class="admin-check">
          <input type="checkbox" name="is_active" value="1" <?php echo (!$editBrand || !empty($editBrand['is_active'])) ? 'checked' : ''; ?>>
          <span>Marque active</span>
        </label>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            <span><?php echo $editBrand ? 'Enregistrer les modifications' : 'Créer la marque'; ?></span>
          </button>
          <?php if ($editBrand): ?>
            <a class="admin-btn admin-btn-ghost" href="brands.php">Annuler</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Liste des marques</h3>
        <p><?php echo count($brands); ?> marque(s)</p>
      </div>
    </div>
    <div class="admin-card-body">
      <?php if (!$dbReady): ?>
        <div class="admin-empty"><i class="fa-solid fa-database"></i><p>Base non prête.</p></div>
      <?php elseif (empty($brands)): ?>
        <div class="admin-empty"><i class="fa-solid fa-truck"></i><p>Aucune marque pour le moment.</p></div>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Marque</th>
                <th>Produits</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($brands as $brand): ?>
                <tr>
                  <td>
                    <div class="admin-table-item">
                      <div class="admin-table-thumb">
                        <?php if (!empty($brand['logo_path'])): ?>
                          <img src="../<?php echo e(ltrim((string)$brand['logo_path'], '/')); ?>" alt="<?php echo e((string)$brand['name']); ?>">
                        <?php else: ?>
                          <span class="admin-table-thumb-fallback"><i class="fa-solid fa-image"></i></span>
                        <?php endif; ?>
                      </div>
                      <div class="cell-main">
                        <strong><?php echo e((string)$brand['name']); ?></strong>
                        <span><?php echo e((string)($brand['slug'] ?? '')); ?></span>
                      </div>
                    </div>
                  </td>
                  <td><?php echo (int)($brand['products_count'] ?? 0); ?></td>
                  <td>
                    <?php if (!empty($brand['is_active'])): ?>
                      <span class="badge badge-success">Active</span>
                    <?php else: ?>
                      <span class="badge badge-muted">Inactive</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="admin-table-actions">
                      <a class="admin-btn admin-btn-secondary admin-btn-sm" href="brands.php?edit=<?php echo (int)$brand['id']; ?>"><i class="fa-solid fa-pen"></i><span>Modifier</span></a>
                      <form method="post" action="actions/brand_delete.php" onsubmit="return confirm('Supprimer cette marque ?');" style="display:inline;">
                        <?php echo tm_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$brand['id']; ?>">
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
