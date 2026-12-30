<?php
/** @var array $categories */
/** @var array $parentOptions */
/** @var array $icons */
$topCount = 0;
$childCount = 0;
foreach ($categories as $cat) {
    if ($cat['parent_id'] === null) {
        $topCount++;
    } else {
        $childCount++;
    }
}
?>

<div class="admin-page-head">
    <p class="admin-page-count"><strong><?= count($categories) ?></strong> categor<?= count($categories) === 1 ? 'y' : 'ies' ?> organising your catalogue — <?= (int) $topCount ?> top-level department<?= $topCount === 1 ? '' : 's' ?> and <?= (int) $childCount ?> sub-categor<?= $childCount === 1 ? 'y' : 'ies' ?>.</p>
</div>

<div class="admin-cols admin-cols-categories">
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Add a category</h2>
                <p>Top-level departments appear in the main navigation. Sub-categories sit under one department (one level deep).</p>
            </div>
        </div>
        <form method="post" action="<?= e(url('/admin/categories')) ?>" class="admin-form">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field">
                    <label for="catName">Category name <span class="req">*</span></label>
                    <input type="text" id="catName" name="name" maxlength="100" placeholder="e.g. Gypsum Screws" required>
                </div>
                <div class="field">
                    <label for="catParent">Parent department</label>
                    <select id="catParent" name="parent_id">
                        <option value="">None — top-level department</option>
                        <?php foreach ($parentOptions as $parent): ?>
                            <option value="<?= (int) $parent['id'] ?>"><?= e($parent['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-hint">Choose a department to make this a sub-category of it.</p>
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
                <p>Categories with products or sub-categories cannot be deleted until those are moved or removed. Sub-categories can only be nested one level deep.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table admin-table-categories">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Parent</th>
                        <th>Products</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <?php $isChild = $cat['parent_id'] !== null; ?>
                        <?php $blocked = (int) $cat['product_count'] > 0 || (int) $cat['child_count'] > 0; ?>
                        <tr class="<?= $isChild ? 'category-row-child' : 'category-row-parent' ?>">
                            <td>
                                <div class="table-product<?= $isChild ? ' category-tree-child' : '' ?>">
                                    <?php if ($isChild): ?><span class="category-tree-branch" aria-hidden="true"><?= icon('chevron-right', 'icon-xs') ?></span><?php endif; ?>
                                    <span class="table-icon-box"><?= icon((string) $cat['icon']) ?></span>
                                    <div>
                                        <div class="table-main"><?= e($cat['name']) ?></div>
                                        <div class="table-sub"><?= e($cat['description'] ?: 'No description yet.') ?></div>
                                        <div class="category-slug-line"><code class="table-code">/<?= e($cat['slug']) ?></code></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($isChild): ?>
                                    <span class="category-parent-tag"><?= e($cat['parent_name']) ?></span>
                                <?php else: ?>
                                    <span class="table-sub">Top-level</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="count-pill"><?= (int) $cat['product_count'] ?></span></td>
                            <td class="table-actions">
                                <a class="icon-btn icon-btn-sm" href="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/edit')) ?>" aria-label="Edit <?= e($cat['name']) ?>" title="Edit category"><?= icon('edit', 'icon-sm') ?></a>
                                <?php if (!$blocked): ?>
                                    <form method="post" action="<?= e(url('/admin/categories/' . (int) $cat['id'] . '/delete')) ?>" data-confirm="Delete the “<?= e($cat['name']) ?>” category?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="icon-btn icon-btn-sm icon-btn-danger" aria-label="Delete <?= e($cat['name']) ?>" title="Delete category"><?= icon('trash', 'icon-sm') ?></button>
                                    </form>
                                <?php else: ?>
                                    <?php $reason = (int) $cat['child_count'] > 0 ? 'Move or delete its sub-categories first' : 'Move or delete its products first'; ?>
                                    <button type="button" class="icon-btn icon-btn-sm" disabled title="<?= e($reason) ?>" aria-label="Category cannot be deleted: <?= e($reason) ?>"><?= icon('trash', 'icon-sm') ?></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
