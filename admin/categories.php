<?php
declare(strict_types=1);

$adminPageTitle = 'CatÃ©gories';
$currentAdminPage = 'categories';
require_once __DIR__ . '/includes/layout_top.php';
require_once __DIR__ . '/../includes/lib/categories.php';

$dbReady = tm_categories_table_ready();
$editId = (int)tm_get('edit', '0');
$editCategory = $editId > 0 ? tm_category_get($editId) : null;
$categories = $dbReady ? tm_categories_all(false) : [];
?>

<div class="admin-page-head">
  <div>
    <p class="admin-kicker">Catalogue</p>
    <h2>CatÃ©gories</h2>
    <p>Ajoutez, modifiez ou supprimez les catÃ©gories (avec image).</p>
  </div>
  <div class="admin-page-actions">
    <?php if ($editCategory): ?>
      <a class="admin-btn admin-btn-secondary" href="categories.php"><i class="fa-solid fa-plus"></i><span>Nouvelle catÃ©gorie</span></a>
    <?php endif; ?>
  </div>
</div>

<?php if (!$dbReady): ?>
  <div class="admin-alert admin-alert-error"><i class="fa-solid fa-triangle-exclamation"></i><span>Table <strong>categories</strong> indisponible. Importez <code>database/backend_schema.sql</code> dans phpMyAdmin.</span></div>
<?php endif; ?>

<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3><?php echo $editCategory ? 'Modifier la catÃ©gorie' : 'Ajouter une catÃ©gorie'; ?></h3>
        <p><?php echo $editCategory ? 'Mettez Ã  jour les informations de la catÃ©gorie.' : 'CrÃ©ez une nouvelle catÃ©gorie pour organiser les produits.'; ?></p>
      </div>
      <?php if ($editCategory): ?>
        <span class="badge <?php echo !empty($editCategory['is_active']) ? 'badge-success' : 'badge-muted'; ?>"><?php echo !empty($editCategory['is_active']) ? 'Active' : 'Inactive'; ?></span>
      <?php endif; ?>
    </div>
    <div class="admin-card-body">
      <form method="post" action="actions/category_save.php" enctype="multipart/form-data" class="admin-form">
        <?php echo tm_csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)($editCategory['id'] ?? 0); ?>">

        <div class="admin-field">
          <label for="name">Nom de la catÃ©gorie *</label>
          <input type="text" id="name" name="name" required maxlength="120" value="<?php echo e((string)($editCategory['name'] ?? '')); ?>" placeholder="Ex: Carrosserie & Ã‰clairage">
        </div>

        <div class="admin-field">
          <label for="description">Description</label>
          <textarea id="description" name="description" placeholder="Description courte de la catÃ©gorie..."><?php echo e((string)($editCategory['description'] ?? '')); ?></textarea>
        </div>

        <div class="admin-field">
          <label for="image">Image catÃ©gorie <?php echo $editCategory ? '(laisser vide pour conserver)' : ''; ?></label>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
          <p class="admin-help">Formats: JPG, PNG, WEBP, GIF. Max 5 Mo.</p>
        </div>

        <?php if (!empty($editCategory['image_path'])): ?>
          <div class="admin-field">
            <label>Image actuelle</label>
            <div class="admin-image-preview">
              <img src="../<?php echo e(ltrim((string)$editCategory['image_path'], '/')); ?>" alt="<?php echo e((string)$editCategory['name']); ?>">
            </div>
          </div>
        <?php endif; ?>

        <label class="admin-check">
          <input type="checkbox" name="is_active" value="1" <?php echo (!$editCategory || !empty($editCategory['is_active'])) ? 'checked' : ''; ?>>
          <span>CatÃ©gorie active</span>
        </label>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            <span><?php echo $editCategory ? 'Enregistrer les modifications' : 'CrÃ©er la catÃ©gorie'; ?></span>
          </button>
          <?php if ($editCategory): ?>
            <a class="admin-btn admin-btn-ghost" href="categories.php">Annuler</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <div>
        <h3>Liste des catÃ©gories</h3>
        <p><?php echo count($categories); ?> catÃ©gorie(s)</p>
      </div>
    </div>
    <div class="admin-card-body">
      <?php if (!$dbReady): ?>
        <div class="admin-empty"><i class="fa-solid fa-database"></i><p>Base non prÃªte.</p></div>
      <?php elseif (empty($categories)): ?>
        <div class="admin-empty"><i class="fa-solid fa-tags"></i><p>Aucune catÃ©gorie pour le moment.</p></div>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>CatÃ©gorie</th>
                <th>Produits</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td>
                    <div class="admin-table-item">
                      <div class="admin-table-thumb">
                        <?php if (!empty($cat['image_path'])): ?>
                          <img src="../<?php echo e(ltrim((string)$cat['image_path'], '/')); ?>" alt="<?php echo e((string)$cat['name']); ?>">
                        <?php else: ?>
                          <span class="admin-table-thumb-fallback"><i class="fa-solid fa-image"></i></span>
                        <?php endif; ?>
                      </div>
                      <div class="cell-main">
                        <strong><?php echo e((string)$cat['name']); ?></strong>
                        <span><?php echo e((string)($cat['slug'] ?? '')); ?></span>
                      </div>
                    </div>
                  </td>
                  <td><?php echo (int)($cat['products_count'] ?? 0); ?></td>
                  <td>
                    <?php if (!empty($cat['is_active'])): ?>
                      <span class="badge badge-success">Active</span>
                    <?php else: ?>
                      <span class="badge badge-muted">Inactive</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="admin-table-actions">
                      <a class="admin-btn admin-btn-secondary admin-btn-sm" href="categories.php?edit=<?php echo (int)$cat['id']; ?>"><i class="fa-solid fa-pen"></i><span>Modifier</span></a>
                      <form method="post" action="actions/category_delete.php" onsubmit="return confirm('Supprimer cette catÃ©gorie ?');" style="display:inline;">
                        <?php echo tm_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$cat['id']; ?>">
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

