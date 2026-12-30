<?php
/** @var array $lines */
/** @var array $totals */
$hasStockIssue = false;
foreach ($lines as $line) {
    if (empty($line['in_stock'])) {
        $hasStockIssue = true;
        break;
    }
}
?>

<section class="page-head page-head-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">Cart</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Your selection</span>
                <h1>Shopping cart</h1>
                <p><?= empty($lines) ? 'Your cart is waiting for its first item.' : 'Review your items, adjust quantities, then head to checkout.' ?></p>
            </div>
            <?php if (!empty($lines)): ?>
                <div class="page-head-stat">
                    <strong><?= (int) $totals['item_count'] ?></strong>
                    <span>line item<?= $totals['item_count'] === 1 ? '' : 's' ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section cart-section">
    <div class="container">
        <?php if (empty($lines)): ?>
            <div class="empty-state empty-state-lg">
                <span class="empty-state-icon"><?= icon('cart') ?></span>
                <h2>Your cart is feeling a little light</h2>
                <p>Explore hinges, plumbing fittings, fasteners, tiles and more — all at trade-friendly prices with fast delivery.</p>
                <div class="empty-state-actions">
                    <a class="btn btn-primary btn-lg" href="<?= e(url('/shop')) ?>">Start shopping <?= icon('arrow-right', 'icon-sm') ?></a>
                    <a class="btn btn-outline btn-lg" href="<?= e(url('/contact')) ?>">Talk to the trade desk</a>
                </div>
            </div>
        <?php else: ?>
            <?= render_inline_cues() ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <div class="cart-list-head">
                        <span>Product</span>
                        <span>Quantity</span>
                        <span>Total</span>
                        <span></span>
                    </div>

                    <?php foreach ($lines as $line): ?>
                        <?php
                        $p = $line['product'];
                        $pid = (int) $p['id'];
                        $qty = (int) $line['quantity'];
                        $maxQty = max(1, (int) $p['stock']);
                        $productUrl = url('/product/' . $p['slug']);
                        ?>
                        <div class="cart-item<?= empty($line['in_stock']) ? ' has-issue' : '' ?>">
                            <a class="cart-item-media" href="<?= e($productUrl) ?>">
                                <img src="<?= e(product_image($p['image'])) ?>" alt="<?= e($p['name']) ?>" width="100" height="100" loading="lazy">
                            </a>

                            <div class="cart-item-info">
                                <span class="cart-item-cat"><?= e($p['category_name']) ?></span>
                                <h3><a href="<?= e($productUrl) ?>"><?= e($p['name']) ?></a></h3>
                                <p class="cart-item-meta">SKU <?= e($p['sku']) ?> · <span><?= e(money($p['price'])) ?> / <?= e($p['unit']) ?></span></p>
                                <?php if (empty($line['in_stock'])): ?>
                                    <p class="cart-item-warning"><?= icon('alert', 'icon-xs') ?> Only <?= (int) $p['stock'] ?> left in stock. Please reduce the quantity to continue.</p>
                                <?php elseif ((int) $p['stock'] <= (int) setting('low_stock_threshold', 10)): ?>
                                    <p class="cart-item-low"><?= icon('info', 'icon-xs') ?> Low stock — <?= (int) $p['stock'] ?> remaining</p>
                                <?php endif; ?>
                            </div>

                            <form class="cart-qty-form" method="post" action="<?= e(url('/cart/update')) ?>">
                                <?= csrf_field() ?>
                                <div class="qty-stepper qty-stepper-sm" data-qty>
                                    <button type="button" data-qty-minus aria-label="Decrease quantity of <?= e($p['name']) ?>"><?= icon('minus', 'icon-xs') ?></button>
                                    <input type="number" name="qty[<?= $pid ?>]" value="<?= $qty ?>" min="1" max="<?= $maxQty ?>" step="1" inputmode="numeric" aria-label="Quantity of <?= e($p['name']) ?>" data-qty-input>
                                    <button type="button" data-qty-plus aria-label="Increase quantity of <?= e($p['name']) ?>"><?= icon('plus', 'icon-xs') ?></button>
                                </div>
                                <button type="submit" class="cart-update-btn">Update</button>
                            </form>

                            <div class="cart-item-total">
                                <span class="cart-item-total-label">Line total</span>
                                <strong><?= e(money($line['line_total'])) ?></strong>
                            </div>

                            <form class="cart-remove-form" method="post" action="<?= e(url('/cart/remove')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                <button type="submit" class="icon-btn icon-btn-danger" aria-label="Remove <?= e($p['name']) ?> from cart" title="Remove item"><?= icon('trash', 'icon-sm') ?></button>
                            </form>
                        </div>
                    <?php endforeach; ?>

                    <div class="cart-items-foot">
                        <a class="link-arrow" href="<?= e(url('/shop')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Continue shopping</a>
                        <form method="post" action="<?= e(url('/cart/clear')) ?>" data-confirm="Remove all items from your cart?">
                            <?= csrf_field() ?>
                            <button type="submit" class="link-danger"><?= icon('trash', 'icon-xs') ?> Clear cart</button>
                        </form>
                    </div>
                </div>

                <aside class="summary-card">
                    <h2>Order summary</h2>

                    <?php if ($totals['free_shipping_threshold'] > 0): ?>
                        <div class="ship-progress<?= $totals['qualifies_free_shipping'] ? ' is-complete' : '' ?>">
                            <p>
                                <?php if ($totals['qualifies_free_shipping']): ?>
                                    <?= icon('check-circle', 'icon-sm') ?> <span><strong>You’ve unlocked free delivery!</strong></span>
                                <?php else: ?>
                                    <?= icon('truck', 'icon-sm') ?> <span>Add <strong><?= e(money($totals['free_shipping_gap'])) ?></strong> more for free delivery.</span>
                                <?php endif; ?>
                            </p>
                            <div class="ship-progress-bar" role="progressbar" aria-valuenow="<?= (int) $totals['progress'] ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progress towards free delivery">
                                <span style="width: <?= (int) $totals['progress'] ?>%"></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <ul class="summary-items">
                        <?php foreach ($lines as $line): ?>
                            <li>
                                <span class="summary-item-name"><?= e($line['product']['name']) ?> <em>× <?= (int) $line['quantity'] ?></em></span>
                                <span class="summary-item-price"><?= e(money($line['line_total'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <dl class="summary-rows">
                        <div>
                            <dt>Subtotal</dt>
                            <dd><?= e(money($totals['subtotal'])) ?></dd>
                        </div>
                        <div>
                            <dt>Delivery</dt>
                            <dd>
                                <?php if ($totals['shipping'] <= 0): ?>
                                    <span class="text-success">Free</span>
                                <?php else: ?>
                                    <?= e(money($totals['shipping'])) ?>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="summary-total">
                            <dt>Total</dt>
                            <dd><?= e(money($totals['total'])) ?></dd>
                        </div>
                    </dl>

                    <?php if ($hasStockIssue): ?>
                        <div class="inline-alert inline-alert-error" role="alert">
                            <?= icon('alert', 'icon-sm') ?>
                            <p>Some quantities exceed available stock. Update the highlighted line(s) to continue.</p>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg btn-block" disabled>Proceed to checkout <?= icon('arrow-right', 'icon-sm') ?></button>
                    <?php else: ?>
                        <a class="btn btn-primary btn-lg btn-block" href="<?= e(url('/checkout')) ?>">Proceed to checkout <?= icon('arrow-right', 'icon-sm') ?></a>
                    <?php endif; ?>

                    <p class="summary-secure"><?= icon('lock', 'icon-xs') ?> Secure checkout — no online card payment required.</p>

                    <div class="summary-perks">
                        <div><?= icon('cash', 'icon-sm') ?><span>Pay cash on delivery</span></div>
                        <div><?= icon('bank', 'icon-sm') ?><span>Or pay by bank transfer</span></div>
                        <div><?= icon('headset', 'icon-sm') ?><span>Help by phone or WhatsApp</span></div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
