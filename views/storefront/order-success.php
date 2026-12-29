<?php
/** @var array $order */
/** @var array $items */
$firstName = explode(' ', trim((string) $order['customer_name']))[0];
$itemCount = 0;
foreach ($items as $item) {
    $itemCount += (int) $item['quantity'];
}
$storeEmail = (string) setting('store_email', '');
$storePhone = (string) setting('store_phone', '');
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhone);
$waText = rawurlencode('Hello, I have a question about my order ' . $order['order_number'] . '.');
$mailSubject = rawurlencode('Payment / question about order ' . $order['order_number']);
?>

<section class="section order-success-section">
    <div class="container">
        <div class="success-hero">
            <span class="success-check" aria-hidden="true"><?= icon('check') ?></span>
            <span class="eyebrow"><span class="eyebrow-dot"></span> Order received</span>
            <h1>Thank you, <?= e($firstName) ?> — your order is in.</h1>
            <p class="success-lead">We’ve received your order and will contact you on <strong><?= e($order['customer_phone']) ?></strong> to confirm stock, delivery timing and payment. Keep your order number handy.</p>

            <div class="success-meta">
                <div>
                    <span>Order number</span>
                    <strong><?= e($order['order_number']) ?></strong>
                </div>
                <div>
                    <span>Placed on</span>
                    <strong><?= e(format_date($order['created_at'], 'd M Y, g:i A')) ?></strong>
                </div>
                <div>
                    <span>Payment method</span>
                    <strong><?= e(payment_method_label($order['payment_method'])) ?></strong>
                </div>
                <div>
                    <span>Order total</span>
                    <strong><?= e(money($order['total'])) ?></strong>
                </div>
            </div>
        </div>

        <div class="success-layout">
            <div class="success-main">
                <?php if ($order['payment_method'] === 'bank_transfer'): ?>
                    <div class="payment-panel payment-panel-bank">
                        <div class="payment-panel-head">
                            <span class="payment-panel-icon"><?= icon('bank') ?></span>
                            <div>
                                <h2>Complete your bank transfer</h2>
                                <p>Transfer the total below and use your order number as the reference.</p>
                            </div>
                            <span class="status-badge status-unpaid">Awaiting payment</span>
                        </div>

                        <dl class="bank-details">
                            <div><dt>Bank</dt><dd><?= e(setting('bank_name', 'Your bank')) ?></dd></div>
                            <div><dt>Account name</dt><dd><?= e(setting('bank_account_name', '—')) ?></dd></div>
                            <div><dt>Account number</dt><dd><?= e(setting('bank_account_number', '—')) ?></dd></div>
                            <div><dt>Branch</dt><dd><?= e(setting('bank_branch', '—')) ?></dd></div>
                            <div><dt>Amount to pay</dt><dd class="bank-amount"><?= e(money($order['total'])) ?></dd></div>
                            <div><dt>Payment reference</dt><dd class="bank-ref"><?= e($order['order_number']) ?></dd></div>
                        </dl>

                        <p class="payment-panel-note"><?= e(setting('bank_instructions', 'Send us your deposit slip once paid and we will confirm your order.')) ?></p>

                        <div class="payment-panel-actions">
                            <?php if ($storeEmail !== ''): ?>
                                <a class="btn btn-primary btn-sm" href="mailto:<?= e($storeEmail) ?>?subject=<?= e($mailSubject) ?>"><?= icon('mail', 'icon-sm') ?> Email deposit slip</a>
                            <?php endif; ?>
                            <?php if ($whatsapp !== ''): ?>
                                <a class="btn btn-outline btn-sm" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> Send on WhatsApp</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="payment-panel payment-panel-cod">
                        <div class="payment-panel-head">
                            <span class="payment-panel-icon"><?= icon('cash') ?></span>
                            <div>
                                <h2>Pay on delivery</h2>
                                <p>No payment has been taken yet — you pay when your order arrives.</p>
                            </div>
                            <span class="status-badge status-pending">Pay on delivery</span>
                        </div>
                        <p class="payment-panel-note">Have <strong><?= e(money($order['total'])) ?></strong> ready for the rider or at our branch. We’ll call you first to confirm the delivery window and final details.</p>
                    </div>
                <?php endif; ?>

                <div class="success-card">
                    <div class="success-card-head">
                        <h2>Items in your order</h2>
                        <span><?= $itemCount ?> item<?= $itemCount === 1 ? '' : 's' ?></span>
                    </div>
                    <ul class="success-items">
                        <?php foreach ($items as $item): ?>
                            <li>
                                <span class="success-item-qty"><?= (int) $item['quantity'] ?>×</span>
                                <span class="success-item-info">
                                    <strong><?= e($item['product_name']) ?></strong>
                                    <small>SKU <?= e($item['product_sku']) ?> · <?= e(money($item['unit_price'])) ?> each</small>
                                </span>
                                <span class="success-item-total"><?= e(money($item['line_total'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <dl class="summary-rows">
                        <div><dt>Subtotal</dt><dd><?= e(money($order['subtotal'])) ?></dd></div>
                        <div><dt>Delivery</dt><dd><?= (float) $order['shipping'] <= 0 ? '<span class="text-success">Free</span>' : e(money($order['shipping'])) ?></dd></div>
                        <div class="summary-total"><dt>Total</dt><dd><?= e(money($order['total'])) ?></dd></div>
                    </dl>
                </div>

                <div class="success-card">
                    <div class="success-card-head">
                        <h2>Delivery details</h2>
                    </div>
                    <div class="delivery-details-grid">
                        <div><span>Recipient</span><strong><?= e($order['customer_name']) ?></strong></div>
                        <div><span>Phone</span><strong><?= e($order['customer_phone']) ?></strong></div>
                        <div><span>Email</span><strong><?= e($order['customer_email']) ?></strong></div>
                        <div><span>Town / city</span><strong><?= e($order['city']) ?></strong></div>
                        <div class="span-2"><span>Delivery address</span><strong><?= e($order['delivery_address']) ?></strong></div>
                        <?php if (!empty($order['notes'])): ?>
                            <div class="span-2"><span>Your notes</span><strong><?= nl2br(e($order['notes'])) ?></strong></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside class="success-side">
                <div class="success-card next-steps">
                    <h2>What happens next</h2>
                    <ol class="next-steps-list">
                        <li>
                            <span class="next-step-num">1</span>
                            <div><strong>We confirm your order</strong><p>Our team checks stock and calls or WhatsApps you on <?= e($order['customer_phone']) ?>.</p></div>
                        </li>
                        <li>
                            <span class="next-step-num">2</span>
                            <div><strong>You pay your way</strong><p><?= $order['payment_method'] === 'bank_transfer' ? 'Complete the bank transfer using your order number as reference.' : 'Pay cash when your order is delivered or collected.' ?></p></div>
                        </li>
                        <li>
                            <span class="next-step-num">3</span>
                            <div><strong>We pack &amp; dispatch</strong><p>Your order is checked, packed and sent to your delivery address.</p></div>
                        </li>
                    </ol>
                </div>

                <div class="success-card success-help">
                    <h2>Need to change something?</h2>
                    <p>Call or message us with your order number and we’ll help.</p>
                    <div class="success-help-actions">
                        <?php if ($storePhone !== ''): ?>
                            <a class="btn btn-outline btn-sm btn-block" href="<?= e($telHref) ?>"><?= icon('phone', 'icon-sm') ?> <?= e($storePhone) ?></a>
                        <?php endif; ?>
                        <?php if ($whatsapp !== ''): ?>
                            <a class="btn btn-outline btn-sm btn-block" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> WhatsApp us</a>
                        <?php endif; ?>
                        <a class="btn btn-primary btn-sm btn-block" href="<?= e(url('/shop')) ?>">Continue shopping</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
