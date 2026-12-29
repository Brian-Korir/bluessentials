<?php
/** @var array $categories */
/** @var array $icons */
?>

<div class="admin-page-head">
    <p class="admin-page-count"><strong><?= count($categories) ?></strong> categor<?= count($categories) === 1 ? 'y' : 'ies' ?> organising your catalogue.</p>
</div>

<div class="admin-cols admin-cols-categories">
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Add a category</h2>
                <p>Departments group products in the storefront navigation and shop filters.</p>
            </div>
        </div>
        <form method="post" action="<?= e(url('/admin/categories')) ?>" class="admin-form">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field">
                    <label for="catName">Category name <span class="req">*</span></label>
                    <input type="text" id="catName" name="name" maxlength="100" placeholder="e.g. Roofing &amp; Gutters" required>
                </div>
                <div class="field">
                    <label for="catSlug">URL slug <span class="optional">(optional)</span></label>
                    <input type="text" id="catSlug" name="slug" maxlength="120" placeholder="auto-generated">
                </div>
                <div class="field">
                    <label for="catIcon">Icon</label>
                    <select id="catIcon" name="icon">
                        <?php foreach ($icons as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $key === 'box' ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field field-full">
                    <label for="catDescription">Short description</label>
                    <textarea id="catDescription" name="description" rows="2" maxlength="255" placeholder="One line describing what belongs in this department."></textarea>
                    <p class="field-hint">Shown on category cards and at the top of the department page.</p>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= icon('plus', 'icon-sm') ?> Add category</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>All categories</h2>
                <p>Categories with products cannot be deleted until those products are moved.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <div class="table-product">
                                    <span class="table-icon-box"><?= icon((string) $cat['icon']) ?></span>
                                    <div>
                                        <div class="table-main"><?= e($cat['name']) ?></div>
                                        <div class="table-sub"><?= e($cat['description'] ?: 'No description yet.') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><code class="table-code"><?= e($cat['slug']) ?></code></td>
                            <td><span class="count-pill"><?= (int) $cat['product_count'] ?></span></td>
                            <td class="table-actions">
                                <a class="icon-btn icon-btn-sm" href="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/edit')) ?>" aria-label="Edit <?= e($cat['name']) ?>" title="Edit category"><?= icon('edit', 'icon-sm') ?></a>
                                <?php if ((int) $cat['product_count'] === 0): ?>
                                    <form method="post" action="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/delete')) ?>" data-confirm="Delete the “<?= e($cat['name']) ?>” category?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="icon-btn icon-btn-sm icon-btn-danger" aria-label="Delete <?= e($cat['name']) ?>" title="Delete category"><?= icon('trash', 'icon-sm') ?></button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="icon-btn icon-btn-sm" disabled title="Move or delete its products first" aria-label="Category has products and cannot be deleted"><?= icon('trash', 'icon-sm') ?></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
