<?php
/** @var array $product */
$discount = discount_percent($product['price'], $product['compare_at_price']);
$stock = (int) $product['stock'];
$inStock = $stock > 0;
$unitsSold = (int) ($product['units_sold'] ?? 0);
$cardReturn = isset($cardReturnTo) ? $cardReturnTo : '/shop';
$productUrl = url('/product/' . $product['slug']);
?>
<article class="product-card">
    <a class="product-card-media" href="<?= e($productUrl) ?>" aria-label="<?= e($product['name']) ?>">
        <img src="<?= e(product_image($product['image'])) ?>" alt="<?= e($product['name']) ?>" width="800" height="800" loading="lazy" decoding="async">
        <span class="product-badges">
            <?php if ($discount > 0): ?>
                <span class="badge badge-sale">Save <?= $discount ?>%</span>
            <?php endif; ?>
            <?php if (!$inStock): ?>
                <span class="badge badge-out">Out of stock</span>
            <?php elseif ((int) $product['featured'] === 1): ?>
                <span class="badge badge-popular">Popular</span>
            <?php endif; ?>
        </span>
    </a>

    <div class="product-card-body">
        <div class="product-card-meta">
            <span class="product-cat"><?= e($product['category_name']) ?></span>
            <span class="product-sku"><?= e($product['sku']) ?></span>
        </div>

        <h3 class="product-card-title"><a href="<?= e($productUrl) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-card-desc"><?= e($product['short_description']) ?></p>

        <div class="product-stats product-card-stats">
            <span class="product-stat<?= $inStock ? '' : ' is-out' ?>">
                <span class="product-stat-dot"></span>Available: <strong><?= $stock ?></strong>
            </span>
            <span class="product-stat">Units sold: <strong><?= $unitsSold ?></strong></span>
        </div>

        <div class="product-card-foot">
            <div class="price-block">
                <span class="price"><?= e(money($product['price'])) ?></span>
                <?php if ($discount > 0): ?>
                    <s class="price-compare"><?= e(money($product['compare_at_price'])) ?></s>
                <?php endif; ?>
                <span class="price-unit">/ <?= e($product['unit']) ?></span>
            </div>
        </div>

        <form class="quick-add-form" method="post" action="<?= e(url('/cart/add')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="redirect_to" value="<?= e($cardReturn) ?>">
            <?php if ($inStock): ?>
                <button type="submit" class="btn btn-quick-add btn-block" aria-label="Add <?= e($product['name']) ?> to cart">
                    <?= icon('cart', 'icon-sm') ?> Add to cart
                </button>
            <?php else: ?>
                <button type="button" class="btn btn-quick-add btn-block" disabled>
                    <?= icon('clock', 'icon-sm') ?> Out of stock
                </button>
            <?php endif; ?>
        </form>
    </div>
</article>
