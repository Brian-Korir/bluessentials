<?php
/** @var array $category */
/** @var array $icons */
/** @var array $errors */
/** @var string $formAction */
?>

<div class="admin-page-head">
    <a class="link-arrow link-arrow-back" href="<?= e(url('/admin/categories')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Back to categories</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="admin-alert admin-alert-error" role="alert">
        <?= icon('alert', 'icon-sm') ?>
        <span>Please fix the highlighted field<?= count($errors) === 1 ? '' : 's' ?> and try again.</span>
    </div>
<?php endif; ?>

<div class="panel admin-narrow-panel">
    <div class="panel-head">
        <div>
            <h2>Category details</h2>
            <p>Changes apply immediately across the storefront navigation, filters and category cards.</p>
        </div>
    </div>

    <form method="post" action="<?= e($formAction) ?>" class="admin-form">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
                <label for="catName">Category name <span class="req">*</span></label>
                <input type="text" id="catName" name="name" value="<?= e($category['name']) ?>" maxlength="100" required>
                <?php if (isset($errors['name'])): ?><p class="field-error"><?= icon('alert', 'icon-xs') ?> <?= e($errors['name']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="catSlug">URL slug</label>
                <input type="text" id="catSlug" name="slug" value="<?= e($category['slug']) ?>" maxlength="120" placeholder="auto-generated">
                <p class="field-hint">Changing this changes the category page URL. Existing links will stop working.</p>
            </div>
            <div class="field<?= isset($errors['icon']) ? ' has-error' : '' ?>">
                <label for="catIcon">Icon</label>
                <select id="catIcon" name="icon">
                    <?php foreach ($icons as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $category['icon'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field field-full<?= isset($errors['description']) ? ' has-error' : '' ?>">
                <label for="catDescription">Short description</label>
                <textarea id="catDescription" name="description" rows="3" maxlength="255"><?= e((string) $category['description']) ?></textarea>
                <p class="field-hint">A single line describing what customers will find in this department.</p>
                <?php if (isset($errors['description'])): ?><p class="field-error"><?= icon('alert', 'icon-xs') ?> <?= e($errors['description']) ?></p><?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= icon('check', 'icon-sm') ?> Save changes</button>
            <a class="btn btn-ghost" href="<?= e(url('/admin/categories')) ?>">Cancel</a>
        </div>
    </form>
</div>
