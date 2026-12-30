<?php
/** @var array $categories */
/** @var array|null $activeCategory */
/** @var array|null $activeParent */
/** @var array $products */
/** @var int $total */
/** @var int $page */
/** @var int $totalPages */
/** @var array $filters */
/** @var array $queryParams */

$buildQuery = function (array $overrides = []) use ($queryParams) {
    $params = array_merge($queryParams, $overrides);
    foreach ($params as $key => $value) {
        if ($value === '' || $value === null || $value === false) {
            unset($params[$key]);
        }
    }
    return '/shop' . (empty($params) ? '' : '?' . http_build_query($params));
};

$allCount = 0;
foreach ($categories as $c) {
    $allCount += (int) $c['total_count'];
}

$hasActiveFilters = ($filters['category'] !== '' || $filters['q'] !== '' || $filters['in_stock']);
$sortOptions = [
    'featured' => 'Recommended',
    'newest' => 'Newest arrivals',
    'best_selling' => 'Best selling',
    'price_asc' => 'Price: low to high',
    'price_desc' => 'Price: high to low',
    'name_asc' => 'Name: A to Z',
];

$heading = $activeCategory ? $activeCategory['name'] : ($filters['q'] !== '' ? 'Search results' : 'All products');
$intro = ($activeCategory && !empty($activeCategory['description']))
    ? $activeCategory['description']
    : (($activeParent && !empty($activeParent['description']))
        ? $activeParent['description']
        : 'Fasteners, fixings, door hardware, bathroom fittings and more — organised so you can find the right part fast.');
$eyebrow = $activeParent ? 'Sub-category' : ($activeCategory ? 'Department' : 'Full catalogue');
?>

<section class="page-head page-head-shop">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a>
            <span>/</span>
            <?php if ($activeCategory): ?>
                <a href="<?= e(url('/shop')) ?>">Shop</a>
                <span>/</span>
                <?php if ($activeParent): ?>
                    <a href="<?= e(url('/shop?category=' . urlencode($activeParent['slug']))) ?>"><?= e($activeParent['name']) ?></a>
                    <span>/</span>
                <?php endif; ?>
                <span class="is-current"><?= e($activeCategory['name']) ?></span>
            <?php else: ?>
                <span class="is-current">Shop</span>
            <?php endif; ?>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> <?= e($eyebrow) ?></span>
                <h1><?= e($heading) ?><?php if (!$activeCategory && $filters['q'] !== ''): ?> <span class="text-muted">for “<?= e($filters['q']) ?>”</span><?php endif; ?></h1>
                <p><?= e($intro) ?></p>
            </div>
            <div class="page-head-stat">
                <strong><?= (int) $total ?></strong>
                <span>product<?= $total === 1 ? '' : 's' ?> found</span>
            </div>
        </div>
    </div>
</section>

<section class="section shop-section">
    <div class="container">
        <div class="shop-layout">
            <div class="filters-backdrop" data-filters-close hidden></div>
            <aside class="shop-sidebar" id="shopFilters" aria-label="Product filters">
                <div class="filter-head">
                    <h2><?= icon('filter', 'icon-sm') ?> Filters</h2>
                    <div class="filter-head-actions">
                        <?php if ($hasActiveFilters): ?><a href="<?= e(url('/shop')) ?>" class="filter-clear">Clear all</a><?php endif; ?>
                        <button type="button" class="filter-close" data-filters-close aria-label="Close filters"><?= icon('close', 'icon-sm') ?></button>
                    </div>
                </div>

                <div class="filter-group">
                    <h3 class="filter-title">Department</h3>
                    <ul class="filter-cats">
                        <li>
                            <a class="filter-cat<?= $filters['category'] === '' ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['category' => '']))) ?>">
                                <span>All products</span>
                                <small><?= $allCount ?></small>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <?php
                            $isParentActive = $filters['category'] === $cat['slug'];
                            $hasActiveChild = false;
                            foreach ($cat['children'] as $child) {
                                if ($filters['category'] === $child['slug']) {
                                    $hasActiveChild = true;
                                    break;
                                }
                            }
                            ?>
                            <li class="filter-cat-group<?= $hasActiveChild ? ' has-active-child' : '' ?>">
                                <a class="filter-cat<?= $isParentActive ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['category' => $cat['slug']]))) ?>">
                                    <span><?= e($cat['name']) ?></span>
                                    <small><?= (int) $cat['total_count'] ?></small>
                                </a>
                                <?php if (!empty($cat['children'])): ?>
                                    <div class="filter-subcats">
                                        <?php foreach ($cat['children'] as $child): ?>
                                            <a class="filter-subcat<?= $filters['category'] === $child['slug'] ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['category' => $child['slug']]))) ?>">
                                                <span><?= e($child['name']) ?></span>
                                                <small><?= (int) $child['own_count'] ?></small>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="filter-group">
                    <h3 class="filter-title">Availability</h3>
                    <form method="get" action="<?= e(url('/shop')) ?>" class="filter-availability">
                        <?php if ($filters['category'] !== ''): ?><input type="hidden" name="category" value="<?= e($filters['category']) ?>"><?php endif; ?>
                        <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
                        <?php if ($filters['sort'] !== 'featured'): ?><input type="hidden" name="sort" value="<?= e($filters['sort']) ?>"><?php endif; ?>
                        <label class="check-row">
                            <input type="checkbox" name="in_stock" value="1" <?= $filters['in_stock'] ? 'checked' : '' ?> data-autosubmit>
                            <span class="check-box"><?= icon('check', 'icon-xs') ?></span>
                            <span>In stock only</span>
                        </label>
                        <noscript><button type="submit" class="btn btn-sm btn-outline btn-block">Apply availability</button></noscript>
                    </form>
                </div>

                <div class="filter-help">
                    <span class="filter-help-icon"><?= icon('headset') ?></span>
                    <h3>Buying for a project?</h3>
                    <p>Send us your list and we’ll confirm stock, bulk pricing and delivery in one reply.</p>
                    <a class="btn btn-outline btn-sm btn-block" href="<?= e(url('/contact')) ?>">Get a quote <?= icon('arrow-right', 'icon-xs') ?></a>
                </div>
            </aside>

            <div class="shop-main">
                <div class="shop-toolbar">
                    <button type="button" class="btn btn-outline btn-sm filter-toggle" data-filters-toggle aria-controls="shopFilters" aria-expanded="false">
                        <?= icon('filter', 'icon-sm') ?> Filters
                        <?php if ($hasActiveFilters): ?><span class="filter-toggle-dot"></span><?php endif; ?>
                    </button>

                    <form class="toolbar-search" method="get" action="<?= e(url('/shop')) ?>" role="search">
                        <?php if ($filters['category'] !== ''): ?><input type="hidden" name="category" value="<?= e($filters['category']) ?>"><?php endif; ?>
                        <?php if ($filters['sort'] !== 'featured'): ?><input type="hidden" name="sort" value="<?= e($filters['sort']) ?>"><?php endif; ?>
                        <?php if ($filters['in_stock']): ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>
                        <label class="sr-only" for="shopSearch">Search products</label>
                        <input id="shopSearch" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search products or SKU…" autocomplete="off">
                        <button type="submit" class="toolbar-search-btn" aria-label="Search"><?= icon('search', 'icon-sm') ?></button>
                    </form>

                    <form class="toolbar-sort" method="get" action="<?= e(url('/shop')) ?>">
                        <?php if ($filters['category'] !== ''): ?><input type="hidden" name="category" value="<?= e($filters['category']) ?>"><?php endif; ?>
                        <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
                        <?php if ($filters['in_stock']): ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>
                        <label for="sortSelect">Sort by</label>
                        <select id="sortSelect" name="sort" data-autosubmit>
                            <?php foreach ($sortOptions as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <noscript><button type="submit" class="btn btn-sm btn-outline">Sort</button></noscript>
                    </form>
                </div>

                <?php if ($hasActiveFilters): ?>
                    <div class="active-filters">
                        <span class="active-filters-label">Active:</span>
                        <?php if ($activeParent): ?>
                            <a class="filter-chip" href="<?= e(url($buildQuery(['category' => $activeParent['slug']]))) ?>"><?= e($activeParent['name']) ?> <?= icon('close', 'icon-xs') ?></a>
                            <a class="filter-chip filter-chip-sub" href="<?= e(url($buildQuery(['category' => '']))) ?>"><?= e($activeCategory['name']) ?> <?= icon('close', 'icon-xs') ?></a>
                        <?php elseif ($activeCategory): ?>
                            <a class="filter-chip" href="<?= e(url($buildQuery(['category' => '']))) ?>"><?= e($activeCategory['name']) ?> <?= icon('close', 'icon-xs') ?></a>
                        <?php endif; ?>
                        <?php if ($filters['q'] !== ''): ?>
                            <a class="filter-chip" href="<?= e(url($buildQuery(['q' => '']))) ?>">“<?= e($filters['q']) ?>” <?= icon('close', 'icon-xs') ?></a>
                        <?php endif; ?>
                        <?php if ($filters['in_stock']): ?>
                            <a class="filter-chip" href="<?= e(url($buildQuery(['in_stock' => false]))) ?>">In stock only <?= icon('close', 'icon-xs') ?></a>
                        <?php endif; ?>
                        <a class="active-filters-clear" href="<?= e(url('/shop')) ?>">Clear all</a>
                    </div>
                <?php endif; ?>

                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <span class="empty-state-icon"><?= icon('search') ?></span>
                        <h2>No products match those filters</h2>
                        <p>Try a different search term, choose another department, or clear your filters to see the full catalogue.</p>
                        <div class="empty-state-actions">
                            <a class="btn btn-primary" href="<?= e(url('/shop')) ?>">Clear filters</a>
                            <a class="btn btn-outline" href="<?= e(url('/contact')) ?>">Ask us to source it</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="product-grid product-grid-3">
                        <?php
                        $cardReturnTo = $buildQuery([]);
                        foreach ($products as $product) {
                            require ROOT_PATH . '/views/partials/product-card.php';
                        }
                        ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="pagination" aria-label="Product pages">
                            <?php if ($page > 1): ?>
                                <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page - 1]))) ?>" aria-label="Previous page"><?= icon('chevron-left', 'icon-sm') ?></a>
                            <?php else: ?>
                                <span class="page-btn page-nav is-disabled" aria-hidden="true"><?= icon('chevron-left', 'icon-sm') ?></span>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php
                                $isEdge = ($i === 1 || $i === $totalPages);
                                $isNear = abs($i - $page) <= 1;
                                if ($totalPages > 7 && !$isEdge && !$isNear) {
                                    if ($i === 2 || $i === $totalPages - 1) {
                                        echo '<span class="page-ellipsis">…</span>';
                                    }
                                    continue;
                                }
                                ?>
                                <a class="page-btn<?= $i === $page ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['page' => $i]))) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page + 1]))) ?>" aria-label="Next page"><?= icon('chevron-right', 'icon-sm') ?></a>
                            <?php else: ?>
                                <span class="page-btn page-nav is-disabled" aria-hidden="true"><?= icon('chevron-right', 'icon-sm') ?></span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
