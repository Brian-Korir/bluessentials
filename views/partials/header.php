<?php
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$phone = (string) setting('store_phone', '');
$announcement = (string) setting('announcement', '');
$navCategories = nav_categories();
$cartCount = Cart::count();

$currentUri = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
$base = base_url();
if ($base !== '' && strpos($currentUri, $base) === 0) {
    $currentUri = substr($currentUri, strlen($base));
}
$relPath = '/' . trim($currentUri, '/');
$isHome = ($relPath === '/');
$isShop = ($relPath === '/shop' || strpos($relPath, '/product/') === 0);
$isAbout = ($relPath === '/about');
$isContact = ($relPath === '/contact');
$isFaq = ($relPath === '/faq');
$isCartPage = ($relPath === '/cart' || $relPath === '/checkout');
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
?>
<?php if ($announcement !== ''): ?>
    <div class="announcement-bar">
        <div class="container announcement-inner">
            <p><?= icon('sparkle', 'icon-xs') ?><span><?= e($announcement) ?></span></p>
            <?php if ($phone !== ''): ?>
                <a href="<?= e($telHref) ?>" class="announcement-phone"><?= icon('phone', 'icon-xs') ?><span><?= e($phone) ?></span></a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e($storeName) ?> — home">
            <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="42" height="42" class="brand-mark">
            <span class="brand-text">
                <strong><?= e($storeName) ?></strong>
                <small>Fasteners · Fixings · Fittings</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="Primary">
            <a class="nav-link<?= $isHome ? ' is-active' : '' ?>" href="<?= e(url('/')) ?>">Home</a>
            <a class="nav-link<?= $relPath === '/shop' ? ' is-active' : '' ?>" href="<?= e(url('/shop')) ?>">Shop</a>
            <div class="nav-item has-dropdown">
                <a class="nav-link<?= ($isShop && $relPath !== '/shop') ? ' is-active' : '' ?>" href="<?= e(url('/shop')) ?>">
                    Categories <?= icon('chevron-down', 'icon-xs') ?>
                </a>
                <div class="nav-dropdown nav-dropdown-wide">
                    <div class="nav-dropdown-head">
                        <span>Shop by department</span>
                        <a href="<?= e(url('/shop')) ?>">View all <?= icon('arrow-right', 'icon-xs') ?></a>
                    </div>
                    <div class="nav-dropdown-grid">
                        <?php foreach ($navCategories as $cat): ?>
                            <div class="nav-dropdown-group">
                                <a class="nav-dropdown-item" href="<?= e(url('/shop?category=' . urlencode($cat['slug']))) ?>">
                                    <span class="cat-icon"><?= icon((string) $cat['icon']) ?></span>
                                    <span class="nav-dropdown-item-text">
                                        <strong><?= e($cat['name']) ?></strong>
                                        <small><?= (int) $cat['total_count'] ?> product<?= (int) $cat['total_count'] === 1 ? '' : 's' ?></small>
                                    </span>
                                </a>
                                <?php if (!empty($cat['children'])): ?>
                                    <div class="nav-dropdown-children">
                                        <?php foreach ($cat['children'] as $child): ?>
                                            <a href="<?= e(url('/shop?category=' . urlencode($child['slug']))) ?>"><?= e($child['name']) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <a class="nav-link<?= $isAbout ? ' is-active' : '' ?>" href="<?= e(url('/about')) ?>">About</a>
            <a class="nav-link<?= $isFaq ? ' is-active' : '' ?>" href="<?= e(url('/faq')) ?>">FAQ</a>
            <a class="nav-link<?= $isContact ? ' is-active' : '' ?>" href="<?= e(url('/contact')) ?>">Contact</a>
        </nav>

        <div class="header-actions">
            <button type="button" class="icon-btn header-search-btn" data-search-toggle aria-label="Search products" aria-expanded="false" aria-controls="searchDrawer">
                <?= icon('search') ?>
            </button>
            <a class="header-cart<?= $isCartPage ? ' is-active' : '' ?>" href="<?= e(url('/cart')) ?>" aria-label="View cart, <?= $cartCount ?> item<?= $cartCount === 1 ? '' : 's' ?>">
                <?= icon('cart') ?>
                <span class="header-cart-label">Cart</span>
                <span class="cart-count" data-cart-count><?= $cartCount ?></span>
            </a>
            <a class="btn btn-primary btn-sm header-cta" href="<?= e(url('/contact')) ?>">Talk to sales</a>
            <button type="button" class="icon-btn mobile-menu-btn" data-nav-toggle aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
                <?= icon('menu') ?>
            </button>
        </div>
    </div>

    <div class="search-drawer" id="searchDrawer" hidden>
        <div class="container search-drawer-inner">
            <form class="search-form-lg" action="<?= e(url('/shop')) ?>" method="get" role="search">
                <?= icon('search') ?>
                <input type="search" name="q" placeholder="Search screws, hinges, locks, pipes…" aria-label="Search products" autocomplete="off" data-search-input>
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
            <button type="button" class="icon-btn" data-search-close aria-label="Close search"><?= icon('close') ?></button>
        </div>
    </div>
</header>

<div class="nav-backdrop" data-nav-close hidden></div>
<div class="mobile-nav" id="mobileNav" hidden>
    <div class="mobile-nav-inner">
        <form class="mobile-search" action="<?= e(url('/shop')) ?>" method="get" role="search">
            <?= icon('search') ?>
            <input type="search" name="q" placeholder="Search products…" aria-label="Search products">
        </form>

        <nav class="mobile-nav-links" aria-label="Mobile">
            <a class="<?= $isHome ? 'is-active' : '' ?>" href="<?= e(url('/')) ?>">Home</a>
            <a class="<?= $relPath === '/shop' ? 'is-active' : '' ?>" href="<?= e(url('/shop')) ?>">Shop all products</a>
            <a class="<?= $isAbout ? 'is-active' : '' ?>" href="<?= e(url('/about')) ?>">About us</a>
            <a class="<?= $isFaq ? 'is-active' : '' ?>" href="<?= e(url('/faq')) ?>">FAQ</a>
            <a class="<?= $isContact ? 'is-active' : '' ?>" href="<?= e(url('/contact')) ?>">Contact us</a>
        </nav>

        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Shop by department</span>
            <div class="mobile-cats">
                <?php foreach ($navCategories as $cat): ?>
                    <div class="mobile-cat-group">
                        <a class="mobile-cat-parent" href="<?= e(url('/shop?category=' . urlencode($cat['slug']))) ?>">
                            <span class="cat-icon"><?= icon((string) $cat['icon']) ?></span>
                            <span><?= e($cat['name']) ?></span>
                            <small><?= (int) $cat['total_count'] ?></small>
                        </a>
                        <?php if (!empty($cat['children'])): ?>
                            <div class="mobile-subcats">
                                <?php foreach ($cat['children'] as $child): ?>
                                    <a href="<?= e(url('/shop?category=' . urlencode($child['slug']))) ?>"><?= e($child['name']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mobile-nav-cta">
            <a class="btn btn-primary btn-block" href="<?= e(url('/shop')) ?>">Start shopping <?= icon('arrow-right', 'icon-sm') ?></a>
            <?php if ($phone !== ''): ?>
                <a class="btn btn-outline btn-block" href="<?= e($telHref) ?>"><?= icon('phone', 'icon-sm') ?> <?= e($phone) ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>
