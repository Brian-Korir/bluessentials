<?php
/** @var array $products */
/** @var array $categories */
/** @var array $filters */
/** @var int $total */
/** @var int $page */
/** @var int $totalPages */
/** @var array $queryParams */
/** @var int $threshold */
$buildQuery = function (array $overrides = []) use ($queryParams) {
    $params = array_merge($queryParams, $overrides);
    foreach ($params as $key => $value) {
        if ($value === '' || $value === null || $value === false || $value === 0) {
            unset($params[$key]);
        }
    }
    return '/admin/products' . (empty($params) ? '' : '?' . http_build_query($params));
};
$hasFilters = ($filters['q'] !== '' || $filters['category'] > 0 || $filters['status'] !== '');
?>

<div class="admin-page-head">
    <p class="admin-page-count"><strong><?= (int) $total ?></strong> product<?= $total === 1 ? '' : 's' ?><?= $hasFilters ? ' match your filters' : ' in the catalogue' ?>.</p>
    <a class="btn btn-primary" href="<?= e(url('/admin/products/new')) ?>"><?= icon('plus', 'icon-sm') ?> Add product</a>
</div>

<div class="panel">
    <form class="admin-filters" method="get" action="<?= e(url('/admin/products')) ?>">
        <div class="admin-filter-field admin-filter-search">
            <label class="sr-only" for="productSearch">Search products</label>
            <?= icon('search', 'icon-sm') ?>
            <input id="productSearch" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search by product name or SKU…">
        </div>
        <div class="admin-filter-field">
            <label class="sr-only" for="filterCategory">Category</label>
            <select id="filterCategory" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (int) $filters['category'] === (int) $cat['id'] ? 'selected' : '' ?>><?= $cat['depth'] > 0 ? '— ' : '' ?><?= e($cat['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-filter-field">
            <label class="sr-only" for="filterStatus">Status</label>
            <select id="filterStatus" name="status">
                <option value="">Any status</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Hidden</option>
                <option value="low" <?= $filters['status'] === 'low' ? 'selected' : '' ?>>Low stock</option>
                <option value="out" <?= $filters['status'] === 'out' ? 'selected' : '' ?>>Out of stock</option>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary btn-sm"><?= icon('filter', 'icon-sm') ?> Apply</button>
        <?php if ($hasFilters): ?>
            <a class="btn btn-ghost btn-sm" href="<?= e(url('/admin/products')) ?>">Reset</a>
        <?php endif; ?>
    </form>

    <?php if (empty($products)): ?>
        <div class="admin-empty">
            <span class="admin-empty-icon"><?= icon('package') ?></span>
            <h3>No products found</h3>
            <p><?= $hasFilters ? 'Try relaxing your filters or searching for a different term.' : 'Add your first product to start building the catalogue.' ?></p>
            <?php if ($hasFilters): ?>
                <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/products')) ?>">Clear filters</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/products/new')) ?>"><?= icon('plus', 'icon-sm') ?> Add product</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table admin-table-products">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $item): ?>
                        <?php
                        $state = product_stock_state((int) $item['stock'], $threshold);
                        $editUrl = url('/admin/products/' . (int) $item['id'] . '/edit');
                        ?>
                        <tr>
                            <td>
                                <div class="table-product">
                                    <img src="<?= e(product_image($item['image'])) ?>" alt="" width="50" height="50" loading="lazy">
                                    <div>
                                        <a class="table-main table-link" href="<?= e($editUrl) ?>"><?= e($item['name']) ?></a>
                                        <div class="table-sub">SKU <?= e($item['sku']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= e($item['category_name']) ?></td>
                            <td>
                                <strong><?= e(money($item['price'])) ?></strong>
                                <?php if ($item['compare_at_price'] !== null && (float) $item['compare_at_price'] > (float) $item['price']): ?>
                                    <div class="table-sub"><s><?= e(money($item['compare_at_price'])) ?></s></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge stock-badge-<?= e($state['key']) ?>"><?= (int) $item['stock'] ?> · <?= e($state['label']) ?></span>
                                <div class="table-sub"><?= (int) $item['units_sold'] ?> sold</div>
                            </td>
                            <td>
                                <?php if ((int) $item['is_active'] === 1): ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-hidden">Hidden</span>
                                <?php endif; ?>
                                <?php if ((int) $item['featured'] === 1): ?>
                                    <div class="table-sub">Featured</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-main"><?= e(format_date($item['updated_at'], 'd M Y')) ?></div>
                                <div class="table-sub"><?= e(format_date($item['updated_at'], 'g:i A')) ?></div>
                            </td>
                            <td class="table-actions">
                                <?php if ((int) $item['is_active'] === 1): ?>
                                    <a class="icon-btn icon-btn-sm" href="<?= e(url('/product/' . $item['slug'])) ?>" target="_blank" rel="noopener" aria-label="View <?= e($item['name']) ?> in store" title="View in store"><?= icon('eye', 'icon-sm') ?></a>
                                <?php endif; ?>
                                <a class="icon-btn icon-btn-sm" href="<?= e($editUrl) ?>" aria-label="Edit <?= e($item['name']) ?>" title="Edit"><?= icon('edit', 'icon-sm') ?></a>
                                <form method="post" action="<?= e(url('/admin/products/' . (int) $item['id'] . '/delete')) ?>" data-confirm="Delete “<?= e($item['name']) ?>”? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-btn icon-btn-sm icon-btn-danger" aria-label="Delete <?= e($item['name']) ?>" title="Delete"><?= icon('trash', 'icon-sm') ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="admin-pagination">
                <span>Page <?= (int) $page ?> of <?= (int) $totalPages ?></span>
                <div class="admin-pagination-links">
                    <?php if ($page > 1): ?>
                        <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page - 1]))) ?>" aria-label="Previous page"><?= icon('chevron-left', 'icon-sm') ?></a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a class="page-btn<?= $i === $page ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['page' => $i]))) ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page + 1]))) ?>" aria-label="Next page"><?= icon('chevron-right', 'icon-sm') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
