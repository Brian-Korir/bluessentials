<?php
/** @var array|null $product */
/** @var array $input */
/** @var array $errors */
/** @var array $categories */
/** @var bool $isEdit */
/** @var string $formAction */
$currentImage = ($product && !empty($product['image'])) ? product_image($product['image']) : '';
$imageUrlValue = isset($input['image_url']) ? (string) $input['image_url'] : '';
$errClass = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
$errMsg = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error">' . icon('alert', 'icon-xs') . ' ' . e($errors[$key]) . '</p>' : '';
};
?>

<div class="admin-page-head">
    <a class="link-arrow link-arrow-back" href="<?= e(url('/admin/products')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Back to products</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="admin-alert admin-alert-error" role="alert">
        <?= icon('alert', 'icon-sm') ?>
        <span>Please fix the <?= count($errors) ?> highlighted field<?= count($errors) === 1 ? '' : 's' ?> below and try again.</span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data" class="admin-form" novalidate>
    <?= csrf_field() ?>

    <div class="admin-form-layout">
        <div class="admin-form-main">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Product information</h2>
                        <p>Everything customers see on the product page.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field field-full<?= e($errClass('name')) ?>">
                        <label for="name">Product name <span class="req">*</span></label>
                        <input type="text" id="name" name="name" value="<?= e($input['name']) ?>" maxlength="180" placeholder="e.g. 4-Inch Stainless Steel Butt Hinge" required>
                        <?= $errMsg('name') ?>
                    </div>

                    <div class="field<?= e($errClass('category_id')) ?>">
                        <label for="category_id">Category <span class="req">*</span></label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Choose a category…</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= (string) $input['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>><?= $cat['depth'] > 0 ? '— ' : '' ?><?= e($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $errMsg('category_id') ?>
                    </div>

                    <div class="field<?= e($errClass('sku')) ?>">
                        <label for="sku">SKU <span class="req">*</span></label>
                        <input type="text" id="sku" name="sku" value="<?= e($input['sku']) ?>" maxlength="60" placeholder="e.g. BE-DA-001" required>
                        <p class="field-hint">A unique code for this product. Shown on invoices and product pages.</p>
                        <?= $errMsg('sku') ?>
                    </div>

                    <div class="field field-full<?= e($errClass('slug')) ?>">
                        <label for="slug">URL slug <span class="optional">(optional)</span></label>
                        <div class="input-prefix">
                            <span>/product/</span>
                            <input type="text" id="slug" name="slug" value="<?= e($input['slug']) ?>" maxlength="200" placeholder="auto-generated-from-name">
                        </div>
                        <p class="field-hint">Leave blank to generate it from the product name. Duplicate slugs get a number added automatically.</p>
                        <?= $errMsg('slug') ?>
                    </div>

                    <div class="field field-full<?= e($errClass('short_description')) ?>">
                        <label for="short_description">Short description <span class="req">*</span></label>
                        <textarea id="short_description" name="short_description" rows="2" maxlength="255" placeholder="One clear sentence that sums up the product." required><?= e($input['short_description']) ?></textarea>
                        <p class="field-hint">Shown on product cards and at the top of the product page. Max 255 characters.</p>
                        <?= $errMsg('short_description') ?>
                    </div>

                    <div class="field field-full<?= e($errClass('description')) ?>">
                        <label for="description">Full description <span class="req">*</span></label>
                        <textarea id="description" name="description" rows="7" placeholder="Describe the product, what it is made of, and what it is best used for." required><?= e($input['description']) ?></textarea>
                        <p class="field-hint">Separate paragraphs with a blank line. Avoid HTML — plain text only.</p>
                        <?= $errMsg('description') ?>
                    </div>

                    <div class="field field-full<?= e($errClass('specs_text')) ?>">
                        <label for="specs_text">Specifications <span class="optional">(optional)</span></label>
                        <textarea id="specs_text" name="specs_text" rows="6" placeholder="Material: Grade 304 stainless steel&#10;Size: 4 inch (102 mm)&#10;Finish: Satin brushed"><?= e($input['specs_text']) ?></textarea>
                        <p class="field-hint">One per line, formatted as <code>Label: Value</code>. These appear in the Specifications tab.</p>
                        <?= $errMsg('specs_text') ?>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Pricing &amp; stock</h2>
                        <p>Prices are shown in your store currency.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field<?= e($errClass('price')) ?>">
                        <label for="price">Selling price <span class="req">*</span></label>
                        <div class="input-prefix input-prefix-short">
                            <span><?= e(setting('currency_symbol', 'KSh')) ?></span>
                            <input type="number" id="price" name="price" value="<?= e($input['price']) ?>" min="0.01" step="0.01" inputmode="decimal" placeholder="0.00" required>
                        </div>
                        <?= $errMsg('price') ?>
                    </div>

                    <div class="field<?= e($errClass('compare_at_price')) ?>">
                        <label for="compare_at_price">Compare-at price <span class="optional">(optional)</span></label>
                        <div class="input-prefix input-prefix-short">
                            <span><?= e(setting('currency_symbol', 'KSh')) ?></span>
                            <input type="number" id="compare_at_price" name="compare_at_price" value="<?= e($input['compare_at_price']) ?>" min="0.01" step="0.01" inputmode="decimal" placeholder="0.00">
                        </div>
                        <p class="field-hint">Shows a crossed-out price and a savings badge. Must be higher than the selling price.</p>
                        <?= $errMsg('compare_at_price') ?>
                    </div>

                    <div class="field<?= e($errClass('stock')) ?>">
                        <label for="stock">Stock quantity <span class="req">*</span></label>
                        <input type="number" id="stock" name="stock" value="<?= e($input['stock']) ?>" min="0" step="1" inputmode="numeric" placeholder="0" required>
                        <p class="field-hint">Use 0 to show the product as out of stock.</p>
                        <?= $errMsg('stock') ?>
                    </div>

                    <div class="field<?= e($errClass('units_sold')) ?>">
                        <label for="units_sold">Units sold</label>
                        <input type="number" id="units_sold" name="units_sold" value="<?= e($input['units_sold']) ?>" min="0" step="1" inputmode="numeric" placeholder="0">
                        <p class="field-hint">Shown on the storefront as “Units sold”. Increases automatically with each new order.</p>
                        <?= $errMsg('units_sold') ?>
                    </div>

                    <div class="field<?= e($errClass('unit')) ?>">
                        <label for="unit">Sold as / unit <span class="req">*</span></label>
                        <input type="text" id="unit" name="unit" value="<?= e($input['unit']) ?>" maxlength="40" placeholder="e.g. piece, pair, box of 100" required>
                        <p class="field-hint">Shown next to the price, e.g. “KSh 450 / pair”.</p>
                        <?= $errMsg('unit') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-form-side">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Product image</h2>
                        <p>Square images work best (800 × 800 px).</p>
                    </div>
                </div>

                <div class="image-preview<?= $currentImage === '' ? ' is-empty' : '' ?>" data-image-preview>
                    <?php if ($currentImage !== ''): ?>
                        <img src="<?= e($currentImage) ?>" alt="Current product image" data-image-preview-img>
                    <?php else: ?>
                        <span class="image-preview-placeholder" data-image-preview-placeholder><?= icon('package') ?><small>No image yet</small></span>
                        <img src="" alt="Selected product image" data-image-preview-img hidden>
                    <?php endif; ?>
                </div>

                <div class="field<?= e($errClass('image_file')) ?>">
                    <label for="image_file"><?= $isEdit && $currentImage !== '' ? 'Replace image' : 'Upload image' ?> <?= (!$isEdit && $currentImage === '') ? '<span class="req">*</span>' : '' ?></label>
                    <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" data-image-input class="file-input">
                    <p class="field-hint">JPG, PNG, WebP or GIF · max 3 MB.<?= $isEdit && $currentImage !== '' ? ' Leave blank to keep the current image.' : '' ?></p>
                    <?= $errMsg('image_file') ?>
                </div>

                <div class="form-divider"><span>or use an image path / URL</span></div>

                <div class="field<?= e($errClass('image_url')) ?>">
                    <label for="image_url">Image URL or path</label>
                    <input type="text" id="image_url" name="image_url" value="<?= e($imageUrlValue) ?>" placeholder="https://… or assets/img/…" maxlength="255">
                    <p class="field-hint">Full <code>https://</code> URL, or a local path such as <code>assets/img/products/part.svg</code>.</p>
                    <?= $errMsg('image_url') ?>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Visibility</h2>
                    </div>
                </div>

                <label class="switch-row">
                    <span class="switch-text">
                        <strong>Active in store</strong>
                        <small>Customers can find and buy this product.</small>
                    </span>
                    <span class="switch">
                        <input type="checkbox" name="is_active" value="1" <?= !empty($input['is_active']) ? 'checked' : '' ?>>
                        <span class="switch-track"></span>
                    </span>
                </label>

                <label class="switch-row">
                    <span class="switch-text">
                        <strong>Featured product</strong>
                        <small>Show on the homepage and prioritise in the shop.</small>
                    </span>
                    <span class="switch">
                        <input type="checkbox" name="featured" value="1" <?= !empty($input['featured']) ? 'checked' : '' ?>>
                        <span class="switch-track"></span>
                    </span>
                </label>
            </div>

            <div class="panel panel-save">
                <button type="submit" class="btn btn-primary btn-lg btn-block"><?= icon('check', 'icon-sm') ?> <?= $isEdit ? 'Save changes' : 'Create product' ?></button>
                <a class="btn btn-ghost btn-block" href="<?= e(url('/admin/products')) ?>">Cancel</a>
                <?php if ($isEdit && (int) $product['is_active'] === 1): ?>
                    <a class="admin-view-link" href="<?= e(url('/product/' . $product['slug'])) ?>" target="_blank" rel="noopener"><?= icon('external', 'icon-xs') ?> View in store</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>
