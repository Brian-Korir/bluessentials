<?php
/** @var array $lines */
/** @var array $totals */
/** @var array $old */
/** @var array $errors */
/** @var bool $hasStockIssue */
$selectedPayment = in_array($old['payment_method'], ['cod', 'bank_transfer'], true) ? $old['payment_method'] : 'cod';
$fieldClass = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
$errorText = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error" id="' . e($key) . '-error">' . icon('alert', 'icon-xs') . ' ' . e($errors[$key]) . '</p>' : '';
};
$invalidAttr = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . e($key) . '-error"' : '';
};
?>

<section class="page-head page-head-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <a href="<?= e(url('/cart')) ?>">Cart</a><span>/</span>
            <span class="is-current">Checkout</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Secure checkout</span>
                <h1>Almost there — tell us where to deliver.</h1>
                <p>No account needed. We’ll confirm stock and delivery with you before dispatch.</p>
            </div>
            <div class="checkout-head-badge"><?= icon('lock') ?><span>Secure &amp; encrypted</span></div>
        </div>
    </div>
</section>

<section class="section checkout-section">
    <div class="container">
        <div class="checkout-layout">
            <div class="checkout-main">
                <?php if (!empty($errors)): ?>
                    <div class="inline-alert inline-alert-error checkout-error-summary" role="alert">
                        <?= icon('alert', 'icon-sm') ?>
                        <div>
                            <strong>Please check the highlighted details:</strong>
                            <ul>
                                <?php foreach ($errors as $message): ?>
                                    <li><?= e($message) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('/checkout')) ?>" class="checkout-form" id="checkoutForm">
                    <?= csrf_field() ?>

                    <section class="checkout-card" aria-labelledby="contactHeading">
                        <div class="checkout-card-head">
                            <span class="checkout-step">1</span>
                            <div>
                                <h2 id="contactHeading">Contact details</h2>
                                <p>So we can confirm your order and delivery window.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="field field-full<?= e($fieldClass('customer_name')) ?>">
                                <label for="customer_name">Full name <span class="req">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" value="<?= e($old['customer_name']) ?>" autocomplete="name" placeholder="e.g. Jane Wanjiku" maxlength="150" required<?= $invalidAttr('customer_name') ?>>
                                <?= $errorText('customer_name') ?>
                            </div>
                            <div class="field<?= e($fieldClass('customer_email')) ?>">
                                <label for="customer_email">Email address <span class="req">*</span></label>
                                <input type="email" id="customer_email" name="customer_email" value="<?= e($old['customer_email']) ?>" autocomplete="email" inputmode="email" placeholder="you@example.com" maxlength="190" required<?= $invalidAttr('customer_email') ?>>
                                <?= $errorText('customer_email') ?>
                            </div>
                            <div class="field<?= e($fieldClass('customer_phone')) ?>">
                                <label for="customer_phone">Phone number <span class="req">*</span></label>
                                <input type="tel" id="customer_phone" name="customer_phone" value="<?= e($old['customer_phone']) ?>" autocomplete="tel" inputmode="tel" placeholder="0712 345 678" maxlength="25" required<?= $invalidAttr('customer_phone') ?>>
                                <?= $errorText('customer_phone') ?>
                            </div>
                        </div>
                    </section>

                    <section class="checkout-card" aria-labelledby="deliveryHeading">
                        <div class="checkout-card-head">
                            <span class="checkout-step">2</span>
                            <div>
                                <h2 id="deliveryHeading">Delivery details</h2>
                                <p>Tell us where the order should go — site, office or home.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="field field-full<?= e($fieldClass('delivery_address')) ?>">
                                <label for="delivery_address">Delivery address <span class="req">*</span></label>
                                <input type="text" id="delivery_address" name="delivery_address" value="<?= e($old['delivery_address']) ?>" autocomplete="street-address" placeholder="Street, building, plot or apartment" maxlength="255" required<?= $invalidAttr('delivery_address') ?>>
                                <?= $errorText('delivery_address') ?>
                            </div>
                            <div class="field<?= e($fieldClass('city')) ?>">
                                <label for="city">Town / city <span class="req">*</span></label>
                                <input type="text" id="city" name="city" value="<?= e($old['city']) ?>" autocomplete="address-level2" placeholder="e.g. Nairobi" maxlength="100" required<?= $invalidAttr('city') ?>>
                                <?= $errorText('city') ?>
                            </div>
                            <div class="field field-full<?= e($fieldClass('notes')) ?>">
                                <label for="notes">Order notes <span class="optional">(optional)</span></label>
                                <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Landmark, delivery instructions, preferred delivery day, or a note about the items…"<?= $invalidAttr('notes') ?>><?= e($old['notes']) ?></textarea>
                                <?= $errorText('notes') ?>
                            </div>
                        </div>
                    </section>

                    <section class="checkout-card" aria-labelledby="paymentHeading">
                        <div class="checkout-card-head">
                            <span class="checkout-step">3</span>
                            <div>
                                <h2 id="paymentHeading">Payment method</h2>
                                <p>Choose how you would like to pay. No payment is taken on this page.</p>
                            </div>
                        </div>

                        <div class="pay-options">
                            <label class="pay-option<?= $selectedPayment === 'cod' ? ' is-selected' : '' ?>">
                                <input type="radio" name="payment_method" value="cod" <?= $selectedPayment === 'cod' ? 'checked' : '' ?> data-pay-option>
                                <span class="pay-radio" aria-hidden="true"></span>
                                <span class="pay-icon"><?= icon('cash') ?></span>
                                <span class="pay-text">
                                    <strong>Cash on delivery</strong>
                                    <small>Pay the rider or at our branch when your order arrives.</small>
                                </span>
                                <span class="pay-tag">Most popular</span>
                            </label>

                            <label class="pay-option<?= $selectedPayment === 'bank_transfer' ? ' is-selected' : '' ?>">
                                <input type="radio" name="payment_method" value="bank_transfer" <?= $selectedPayment === 'bank_transfer' ? 'checked' : '' ?> data-pay-option>
                                <span class="pay-radio" aria-hidden="true"></span>
                                <span class="pay-icon"><?= icon('bank') ?></span>
                                <span class="pay-text">
                                    <strong>Bank transfer</strong>
                                    <small>Get our account details after checkout and pay using your order number as reference.</small>
                                </span>
                            </label>
                        </div>
                        <?= $errorText('payment_method') ?>
                    </section>

                    <?php if ($hasStockIssue): ?>
                        <div class="inline-alert inline-alert-error" role="alert">
                            <?= icon('alert', 'icon-sm') ?>
                            <p>One or more items in your cart exceed available stock. <a href="<?= e(url('/cart')) ?>">Update your cart</a> to continue.</p>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary btn-lg btn-block place-order-btn"<?= $hasStockIssue ? ' disabled' : '' ?>>
                        <?= icon('lock', 'icon-sm') ?> Place order <span class="btn-sep">·</span> <?= e(money($totals['total'])) ?>
                    </button>
                    <p class="checkout-terms"><?= icon('shield', 'icon-xs') ?> By placing your order you agree to be contacted about stock, delivery and payment. We confirm every order before dispatch.</p>
                </form>
            </div>

            <aside class="summary-card checkout-summary">
                <div class="checkout-summary-head">
                    <h2>Order summary</h2>
                    <a href="<?= e(url('/cart')) ?>" class="link-arrow">Edit cart</a>
                </div>

                <ul class="checkout-items">
                    <?php foreach ($lines as $line): ?>
                        <?php $p = $line['product']; ?>
                        <li class="<?= empty($line['in_stock']) ? 'has-issue' : '' ?>">
                            <span class="checkout-item-media">
                                <img src="<?= e(product_image($p['image'])) ?>" alt="<?= e($p['name']) ?>" width="64" height="64" loading="lazy">
                                <span class="checkout-item-qty"><?= (int) $line['quantity'] ?></span>
                            </span>
                            <span class="checkout-item-info">
                                <strong><?= e($p['name']) ?></strong>
                                <small><?= (int) $line['quantity'] ?> × <?= e(money($p['price'])) ?> / <?= e($p['unit']) ?></small>
                                <?php if (empty($line['in_stock'])): ?>
                                    <em class="checkout-item-warning">Only <?= (int) $p['stock'] ?> in stock</em>
                                <?php endif; ?>
                            </span>
                            <span class="checkout-item-price"><?= e(money($line['line_total'])) ?></span>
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

                <?php if ($totals['free_shipping_threshold'] > 0): ?>
                    <div class="summary-delivery-note">
                        <?= icon('truck', 'icon-sm') ?>
                        <?php if ($totals['qualifies_free_shipping']): ?>
                            <span>Your order qualifies for <strong>free delivery</strong>.</span>
                        <?php else: ?>
                            <span>Add <strong><?= e(money($totals['free_shipping_gap'])) ?></strong> more to unlock free delivery.</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="summary-perks">
                    <div><?= icon('lock', 'icon-sm') ?><span>Your details are only used to fulfil this order</span></div>
                    <div><?= icon('cash', 'icon-sm') ?><span>Pay on delivery or by bank transfer</span></div>
                    <div><?= icon('headset', 'icon-sm') ?><span>Questions? Call or WhatsApp our trade desk</span></div>
                </div>
            </aside>
        </div>
    </div>
</section>
