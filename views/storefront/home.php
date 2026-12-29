<?php
$featuredBySku = [];
foreach ($featured as $fp) {
    $featuredBySku[$fp['sku']] = $fp;
}
$heroMain = $featuredBySku['BE-DH-002'] ?? ($featured[0] ?? null);
$heroSide = $featuredBySku['BE-PL-004'] ?? ($featured[1] ?? $heroMain);
$heroThreshold = (float) setting('free_shipping_threshold', 15000);

$heroTitleRaw = (string) setting('hero_title', 'Trade-grade hardware. Built for the finished job.');
$titleParts = explode('. ', $heroTitleRaw, 2);
$titleHtml = e($titleParts[0]) . (isset($titleParts[1]) ? '.<br><span class="hero-title-accent">' . e($titleParts[1]) . '</span>' : '');

$categoryTones = ['tone-door', 'tone-plumbing', 'tone-fastener', 'tone-tiling', 'tone-site'];
?>

<!-- ============================== HERO ============================== -->
<section class="hero">
    <div class="hero-bg" aria-hidden="true">
        <span class="hero-orb hero-orb-1"></span>
        <span class="hero-orb hero-orb-2"></span>
        <span class="hero-grid"></span>
    </div>
    <div class="container hero-inner">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> <?= e(setting('hero_eyebrow', 'Your trade hardware partner')) ?></span>
            <h1><?= $titleHtml ?></h1>
            <p class="hero-subtitle"><?= e(setting('hero_subtitle', 'Hinges, pipes, fittings and finishes — imported in bulk, quality checked, and delivered to your site at prices that respect your margin.')) ?></p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('/shop')) ?>">Shop all products <?= icon('arrow-right', 'icon-sm') ?></a>
                <a class="btn btn-outline btn-lg" href="<?= e(url('/shop#departments')) ?>">Browse departments</a>
            </div>
            <div class="hero-proof">
                <div class="hero-proof-item">
                    <span class="proof-icon"><?= icon('tag') ?></span>
                    <div><strong>Direct import pricing</strong><span>Margin-friendly trade rates</span></div>
                </div>
                <div class="hero-proof-item">
                    <span class="proof-icon"><?= icon('shield') ?></span>
                    <div><strong>Quality checked</strong><span>Trade-grade stock only</span></div>
                </div>
                <div class="hero-proof-item">
                    <span class="proof-icon"><?= icon('truck') ?></span>
                    <div><strong>Site-ready delivery</strong><span>Nationwide dispatch</span></div>
                </div>
            </div>
        </div>

        <div class="hero-visual" aria-label="Featured products">
            <div class="hero-panel">
                <div class="hero-panel-grid" aria-hidden="true"></div>
                <div class="hero-panel-label"><span>BLU / TRADE CATALOGUE</span><span>VOL. 01</span></div>

                <?php if ($heroMain): ?>
                    <a class="hero-card hero-card-main" href="<?= e(url('/product/' . $heroMain['slug'])) ?>">
                        <span class="hero-card-tag"><?= e($heroMain['category_name']) ?></span>
                        <img src="<?= e(product_image($heroMain['image'])) ?>" alt="<?= e($heroMain['name']) ?>" width="800" height="800">
                        <div class="hero-card-info">
                            <strong><?= e($heroMain['name']) ?></strong>
                            <span><?= e(money($heroMain['price'])) ?> <small>/ <?= e($heroMain['unit']) ?></small></span>
                        </div>
                    </a>
                <?php endif; ?>

                <?php if ($heroSide): ?>
                    <a class="hero-card hero-card-side" href="<?= e(url('/product/' . $heroSide['slug'])) ?>">
                        <img src="<?= e(product_image($heroSide['image'])) ?>" alt="<?= e($heroSide['name']) ?>" width="800" height="800">
                        <div class="hero-card-info">
                            <strong><?= e($heroSide['name']) ?></strong>
                            <span><?= e(money($heroSide['price'])) ?></span>
                        </div>
                    </a>
                <?php endif; ?>

                <div class="hero-float hero-float-delivery">
                    <span class="hero-float-icon"><?= icon('truck') ?></span>
                    <div>
                        <strong>Free delivery</strong>
                        <span>on orders over <?= e(money($heroThreshold)) ?></span>
                    </div>
                </div>

                <div class="hero-float hero-float-stock">
                    <span class="hero-float-pulse"></span>
                    <div>
                        <strong><?= (int) $stats['products'] ?> product lines in stock</strong>
                        <span>Across <?= (int) $stats['categories'] ?> departments</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================ TRUST STRIP ============================ -->
<section class="trust-strip" aria-label="Why buy from us">
    <div class="container trust-strip-inner">
        <div class="trust-item">
            <span class="trust-icon"><?= icon('tag') ?></span>
            <div><strong>Importer pricing</strong><span>Buy closer to the source and protect your margin.</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><?= icon('shield') ?></span>
            <div><strong>Checked before dispatch</strong><span>Every batch is inspected for finish and fit.</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><?= icon('truck') ?></span>
            <div><strong>Nationwide delivery</strong><span>Flat-rate shipping, free over <?= e(money($heroThreshold)) ?>.</span></div>
        </div>
        <div class="trust-item">
            <span class="trust-icon"><?= icon('headset') ?></span>
            <div><strong>Real trade support</strong><span>Help matching parts and quantities before you buy.</span></div>
        </div>
    </div>
</section>

<!-- ============================== CATEGORIES ============================== -->
<section class="section categories-section" id="departments">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Shop by department</span>
                <h2>Everything the job needs,<br>under one roof.</h2>
            </div>
            <a class="link-arrow" href="<?= e(url('/shop')) ?>">View all products <?= icon('arrow-right', 'icon-sm') ?></a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $i => $cat): ?>
                <?php $tone = $categoryTones[$i % count($categoryTones)]; ?>
                <a class="category-card <?= e($tone) ?>" href="<?= e(url('/shop?category=' . urlencode($cat['slug']))) ?>">
                    <div class="category-card-top">
                        <span class="category-icon"><?= icon((string) $cat['icon']) ?></span>
                        <span class="category-count"><?= (int) $cat['product_count'] ?> item<?= (int) $cat['product_count'] === 1 ? '' : 's' ?></span>
                    </div>
                    <div class="category-card-body">
                        <h3><?= e($cat['name']) ?></h3>
                        <p><?= e($cat['description']) ?></p>
                    </div>
                    <span class="category-card-link">Explore department <?= icon('arrow-right', 'icon-sm') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== FEATURED ============================== -->
<section class="section featured-section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Trade favourites</span>
                <h2>Stock that gets the job done.</h2>
                <p class="section-sub">Reliable, site-tested essentials our customers reorder project after project.</p>
            </div>
            <a class="link-arrow" href="<?= e(url('/shop')) ?>">Shop all products <?= icon('arrow-right', 'icon-sm') ?></a>
        </div>

        <div class="product-grid product-grid-4">
            <?php
            $cardReturnTo = '/';
            foreach ($featured as $product) {
                require ROOT_PATH . '/views/partials/product-card.php';
            }
            ?>
        </div>
    </div>
</section>

<!-- ============================== TRADE BANNER ============================== -->
<section class="section trade-section">
    <div class="container">
        <div class="trade-banner">
            <div class="trade-banner-bg" aria-hidden="true">
                <span class="trade-orb trade-orb-1"></span>
                <span class="trade-orb trade-orb-2"></span>
                <span class="trade-grid"></span>
            </div>
            <div class="trade-banner-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> For contractors &amp; developers</span>
                <h2>Built for the trade.<br>Priced for the project.</h2>
                <p>Whether you are fitting out one bathroom or handing over a block of apartments, consolidate your hardware list with one supplier and one delivery.</p>
                <ul class="check-list check-list-light">
                    <li><?= icon('check', 'icon-sm') ?> Volume-friendly pricing on bulk orders</li>
                    <li><?= icon('check', 'icon-sm') ?> Sourcing help for matching and hard-to-find parts</li>
                    <li><?= icon('check', 'icon-sm') ?> Delivery to site, office or your preferred branch</li>
                </ul>
                <div class="trade-actions">
                    <a class="btn btn-accent btn-lg" href="<?= e(url('/contact')) ?>">Request a quote <?= icon('arrow-right', 'icon-sm') ?></a>
                    <a class="btn btn-light-outline btn-lg" href="<?= e(url('/about')) ?>">How we work</a>
                </div>
            </div>

            <div class="trade-banner-visual">
                <div class="trade-card">
                    <div class="trade-card-head">
                        <div>
                            <span class="trade-card-label">Project supply list</span>
                            <strong>Apartment fit-out · Block B</strong>
                        </div>
                        <span class="badge badge-soft">Site-ready</span>
                    </div>
                    <ul class="trade-list">
                        <li>
                            <span class="trade-list-icon"><?= icon('door') ?></span>
                            <div><strong>Door hardware</strong><small>Hinges · closers · handles · locks</small></div>
                            <span class="trade-list-check"><?= icon('check', 'icon-xs') ?></span>
                        </li>
                        <li>
                            <span class="trade-list-icon"><?= icon('droplet') ?></span>
                            <div><strong>Plumbing &amp; fittings</strong><small>Pipes · valves · mixers · connectors</small></div>
                            <span class="trade-list-check"><?= icon('check', 'icon-xs') ?></span>
                        </li>
                        <li>
                            <span class="trade-list-icon"><?= icon('tile') ?></span>
                            <div><strong>Tiling &amp; finishes</strong><small>Tiles · adhesive · sealants</small></div>
                            <span class="trade-list-check"><?= icon('check', 'icon-xs') ?></span>
                        </li>
                        <li>
                            <span class="trade-list-icon"><?= icon('bolt') ?></span>
                            <div><strong>Fasteners &amp; fixings</strong><small>Screws · anchors · wall plugs</small></div>
                            <span class="trade-list-check"><?= icon('check', 'icon-xs') ?></span>
                        </li>
                    </ul>
                    <div class="trade-card-foot">
                        <span>One supplier. One invoice. One delivery.</span>
                        <?= icon('truck', 'icon-sm') ?>
                    </div>
                </div>
                <div class="trade-float">
                    <span class="trade-float-icon"><?= icon('tag') ?></span>
                    <div><strong>Bulk pricing</strong><span>Better rates as quantities grow</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================== HOW IT WORKS ============================== -->
<section class="section steps-section">
    <div class="container">
        <div class="section-head section-head-center">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Simple from start to site</span>
                <h2>Ordering is as straightforward as it should be.</h2>
            </div>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <span class="step-number">01</span>
                <span class="step-icon"><?= icon('cart') ?></span>
                <h3>Build your list</h3>
                <p>Browse the catalogue, pick your products and add them to your cart. No account needed.</p>
            </div>
            <div class="step-card">
                <span class="step-number">02</span>
                <span class="step-icon"><?= icon('phone') ?></span>
                <h3>We confirm everything</h3>
                <p>We check stock, delivery details and totals, then contact you to confirm the order.</p>
            </div>
            <div class="step-card">
                <span class="step-number">03</span>
                <span class="step-icon"><?= icon('truck') ?></span>
                <h3>Pay your way, get it delivered</h3>
                <p>Choose cash on delivery or bank transfer. We pack and dispatch to your site or branch.</p>
            </div>
        </div>
    </div>
</section>
