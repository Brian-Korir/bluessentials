<?php
/** @var array $product */
/** @var array $specs */
/** @var array $related */
/** @var array|null $parentCategory */
$stock = (int) $product['stock'];
$inStock = $stock > 0;
$unitsSold = (int) ($product['units_sold'] ?? 0);
$stockState = product_stock_state($stock);
$discount = discount_percent($product['price'], $product['compare_at_price']);
$threshold = (float) setting('free_shipping_threshold', 15000);
$flatRate = (float) setting('shipping_flat_rate', 500);
$categoryUrl = url('/shop?category=' . urlencode($product['category_slug']));
$parentUrl = $parentCategory ? url('/shop?category=' . urlencode($parentCategory['slug'])) : '';
$phone = (string) setting('store_phone', '');
$specRows = $specs;
$specRows['Brand'] = (string) setting('store_name', 'Blue Essentials Ltd');
$specRows['SKU'] = $product['sku'];
$specRows['Sold as'] = $product['unit'];
$specRows['Department'] = $parentCategory ? $parentCategory['name'] . ' — ' . $product['category_name'] : $product['category_name'];
$relatedHeading = $parentCategory ? $parentCategory['name'] : $product['category_name'];
$relatedUrl = $parentCategory ? $parentUrl : $categoryUrl;
?>

<section class="product-page">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <a href="<?= e(url('/shop')) ?>">Shop</a><span>/</span>
            <?php if ($parentCategory): ?>
                <a href="<?= e($parentUrl) ?>"><?= e($parentCategory['name']) ?></a><span>/</span>
            <?php endif; ?>
            <a href="<?= e($categoryUrl) ?>"><?= e($product['category_name']) ?></a><span>/</span>
            <span class="is-current"><?= e($product['name']) ?></span>
        </nav>

        <div class="product-layout">
            <div class="product-gallery">
                <div class="product-image-card">
                    <span class="product-badges">
                        <?php if ($discount > 0): ?><span class="badge badge-sale">Save <?= $discount ?>%</span><?php endif; ?>
                        <?php if ($discount === 0 && (int) $product['featured'] === 1): ?><span class="badge badge-popular">Trade favourite</span><?php endif; ?>
                    </span>
                    <img src="<?= e(product_image($product['image'])) ?>" alt="<?= e($product['name']) ?>" width="800" height="800">
                    <span class="product-image-caption"><?= e($product['category_name']) ?> · <?= e($product['sku']) ?></span>
                </div>

                <div class="product-assurance">
                    <div class="assurance-item">
                        <span class="assurance-icon"><?= icon('shield') ?></span>
                        <div><strong>Quality checked</strong><span>Inspected before dispatch</span></div>
                    </div>
                    <div class="assurance-item">
                        <span class="assurance-icon"><?= icon('truck') ?></span>
                        <div><strong>Fast dispatch</strong><span>Nationwide delivery</span></div>
                    </div>
                    <div class="assurance-item">
                        <span class="assurance-icon"><?= icon('cash') ?></span>
                        <div><strong>Flexible payment</strong><span>Cash on delivery or bank</span></div>
                    </div>
                </div>
            </div>

            <div class="product-info">
                <a class="product-cat-pill" href="<?= e($categoryUrl) ?>"><?= icon('tag', 'icon-xs') ?> <?= e($product['category_name']) ?></a>
                <h1><?= e($product['name']) ?></h1>

                <div class="product-meta-row">
                    <span class="stock-pill stock-<?= e($stockState['key']) ?>">
                        <span class="stock-dot"></span> <?= e($stockState['label']) ?>
                    </span>
                    <span class="meta-sep">·</span>
                    <span class="product-sku">SKU <?= e($product['sku']) ?></span>
                </div>

                <div class="product-stats product-page-stats">
                    <span class="product-stat<?= $inStock ? '' : ' is-out' ?>">
                        <span class="product-stat-dot"></span>Available: <strong><?= $stock ?></strong>
                    </span>
                    <span class="product-stat">Units sold: <strong><?= $unitsSold ?></strong></span>
                </div>

                <p class="product-lead"><?= e($product['short_description']) ?></p>

                <div class="product-price-row">
                    <span class="product-price"><?= e(money($product['price'])) ?></span>
                    <div class="product-price-aside">
                        <?php if ($discount > 0): ?>
                            <s class="product-compare"><?= e(money($product['compare_at_price'])) ?></s>
                            <span class="save-pill">You save <?= e(money((float) $product['compare_at_price'] - (float) $product['price'])) ?></span>
                        <?php endif; ?>
                        <span class="product-unit">per <?= e($product['unit']) ?></span>
                    </div>
                </div>

                <?php if ($inStock): ?>
                    <form class="product-buy-form" method="post" action="<?= e(url('/cart/add')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <input type="hidden" name="redirect_to" value="/product/<?= e($product['slug']) ?>">

                        <label class="buy-label" for="productQty">Quantity</label>
                        <div class="buy-row">
                            <div class="qty-stepper" data-qty>
                                <button type="button" data-qty-minus aria-label="Decrease quantity"><?= icon('minus', 'icon-sm') ?></button>
                                <input id="productQty" type="number" name="quantity" value="1" min="1" max="<?= $stock ?>" step="1" inputmode="numeric" aria-label="Quantity" data-qty-input>
                                <button type="button" data-qty-plus aria-label="Increase quantity"><?= icon('plus', 'icon-sm') ?></button>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-add-to-cart">
                                <?= icon('cart', 'icon-sm') ?> Add to cart
                            </button>
                        </div>
                        <button type="submit" name="buy_now" value="1" class="btn btn-secondary btn-lg btn-block btn-buy-now">
                            <?= icon('bolt', 'icon-sm') ?> Buy now — go to checkout
                        </button>
                        <?php if ($stockState['key'] === 'low'): ?>
                            <p class="buy-low-stock"><?= icon('alert', 'icon-xs') ?> Selling fast — only <?= $stock ?> left in stock.</p>
                        <?php endif; ?>
                    </form>
                <?php else: ?>
                    <div class="out-of-stock-box">
                        <span class="out-of-stock-icon"><?= icon('clock') ?></span>
                        <div>
                            <strong>This item is currently out of stock</strong>
                            <p>We restock regularly. Contact the trade desk and we’ll let you know as soon as it lands.</p>
                        </div>
                        <a class="btn btn-primary" href="<?= e(url('/contact')) ?>">Enquire about restock</a>
                    </div>
                <?php endif; ?>

                <ul class="product-perks">
                    <li>
                        <span class="perk-icon"><?= icon('truck', 'icon-sm') ?></span>
                        <span><strong>Free delivery over <?= e(money($threshold)) ?></strong> — otherwise a flat <?= e(money($flatRate)) ?> anywhere we deliver.</span>
                    </li>
                    <li>
                        <span class="perk-icon"><?= icon('bank', 'icon-sm') ?></span>
                        <span><strong>Pay on delivery or by bank transfer.</strong> No card details needed online.</span>
                    </li>
                    <li>
                        <span class="perk-icon"><?= icon('headset', 'icon-sm') ?></span>
                        <span><strong>Need help choosing?</strong> Call or WhatsApp us<?= $phone !== '' ? ' on ' . e($phone) : '' ?> before you order.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="product-tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Product information">
                <button type="button" class="tab-btn is-active" id="tab-overview" role="tab" aria-selected="true" aria-controls="panel-overview" data-tab="overview">Overview</button>
                <button type="button" class="tab-btn" id="tab-specs" role="tab" aria-selected="false" aria-controls="panel-specs" data-tab="specs" tabindex="-1">Specifications</button>
                <button type="button" class="tab-btn" id="tab-delivery" role="tab" aria-selected="false" aria-controls="panel-delivery" data-tab="delivery" tabindex="-1">Delivery &amp; payment</button>
            </div>

            <div class="tab-panel is-active" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" data-panel="overview">
                <div class="prose">
                    <?= paragraphs((string) $product['description']) ?>
                </div>
            </div>

            <div class="tab-panel" id="panel-specs" role="tabpanel" aria-labelledby="tab-specs" data-panel="specs" hidden>
                <?php if (!empty($specRows)): ?>
                    <dl class="spec-grid">
                        <?php foreach ($specRows as $label => $value): ?>
                            <div class="spec-row">
                                <dt><?= e($label) ?></dt>
                                <dd><?= e($value) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                <?php else: ?>
                    <p class="text-muted">Full specifications for this product are available on request.</p>
                <?php endif; ?>
            </div>

            <div class="tab-panel" id="panel-delivery" role="tabpanel" aria-labelledby="tab-delivery" data-panel="delivery" hidden>
                <div class="delivery-grid">
                    <div class="delivery-card">
                        <span class="delivery-card-icon"><?= icon('truck') ?></span>
                        <h3>Delivery</h3>
                        <p>Orders over <?= e(money($threshold)) ?> are delivered free. Below that, a flat delivery fee of <?= e(money($flatRate)) ?> applies. We confirm the delivery window with you after your order is placed.</p>
                    </div>
                    <div class="delivery-card">
                        <span class="delivery-card-icon"><?= icon('bank') ?></span>
                        <h3>Payment</h3>
                        <p>Choose cash on delivery or bank transfer at checkout. For bank transfers, your order number is your payment reference, and we confirm the order once payment clears.</p>
                    </div>
                    <div class="delivery-card">
                        <span class="delivery-card-icon"><?= icon('headset') ?></span>
                        <h3>Trade support</h3>
                        <p>Buying in volume or matching an existing fitting? Send us your list or a photo and we’ll confirm quantities, pricing and lead times before you commit.</p>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($related)): ?>
            <section class="related-section">
                <div class="section-head">
                    <div>
                        <span class="eyebrow"><span class="eyebrow-dot"></span> Complete the job</span>
                        <h2>More from <?= e($relatedHeading) ?></h2>
                    </div>
                    <a class="link-arrow" href="<?= e($relatedUrl) ?>">View <?= $parentCategory ? 'department' : 'category' ?> <?= icon('arrow-right', 'icon-sm') ?></a>
                </div>
                <div class="product-grid product-grid-4">
                    <?php
                    $cardReturnTo = '/product/' . $product['slug'];
                    foreach ($related as $product) {
                        require ROOT_PATH . '/views/partials/product-card.php';
                    }
                    ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</section>
