<?php
$threshold = (float) setting('free_shipping_threshold', 15000);
$flatRate = (float) setting('shipping_flat_rate', 500);
$storeEmail = (string) setting('store_email', 'info@blueessentials.co.ke');
$storePhone = (string) setting('store_phone', '');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$storeAddress = (string) setting('store_address', 'Crystal Complex, Karuguru Road, Off Eastern Bypass, Nairobi, Kenya');
$waText = rawurlencode('Hello Blue Essentials, I have a question about delivery / returns:');
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhone);
?>

<section class="page-head page-head-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">Delivery &amp; returns</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Customer service</span>
                <h1>Delivery &amp; returns</h1>
                <p>How we get your order to site, office or branch — and what to do if something is not right.</p>
            </div>
        </div>
    </div>
</section>

<section class="section info-section">
    <div class="container info-layout">
        <div class="info-main">
            <div class="info-card">
                <span class="info-card-icon"><?= icon('truck') ?></span>
                <h2>Delivery areas &amp; timelines</h2>
                <p>We deliver nationwide across Kenya from our Nairobi base. Orders are picked and packed once we have confirmed stock and payment details with you.</p>
                <ul class="check-list">
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Nairobi &amp; surrounding areas:</strong> typically 1 – 2 business days after order confirmation.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Other towns &amp; regions:</strong> typically 2 – 5 business days, depending on the courier route.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Large or bulk project orders:</strong> we agree a delivery schedule with you before dispatch.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Order confirmation:</strong> we contact you after checkout to confirm stock, totals and the delivery window for your location.</span></li>
                </ul>
                <p class="info-note"><?= icon('info', 'icon-xs') ?> Timelines are estimates and may be affected by courier delays, weather or public holidays. We keep you updated if anything changes.</p>
            </div>

            <div class="info-card">
                <span class="info-card-icon"><?= icon('tag') ?></span>
                <h2>Delivery fees</h2>
                <div class="info-fee-grid">
                    <div class="info-fee">
                        <span>Orders below <?= e(money($threshold)) ?></span>
                        <strong><?= e(money($flatRate)) ?> flat delivery fee</strong>
                    </div>
                    <div class="info-fee info-fee-highlight">
                        <span>Orders of <?= e(money($threshold)) ?> or more</span>
                        <strong>Free delivery</strong>
                    </div>
                </div>
                <p>The delivery fee is calculated automatically at checkout and shown in your order summary before you place the order. For bulky or out-of-area deliveries, we may contact you to agree a separate cost before dispatch.</p>
            </div>

            <div class="info-card">
                <span class="info-card-icon"><?= icon('bank') ?></span>
                <h2>Paying for your order</h2>
                <p>We keep payment simple and transparent. No card details are collected on this website.</p>
                <ul class="check-list">
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Cash on delivery:</strong> pay the delivery rider or our team when your order arrives. Please have the exact total ready where possible.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Bank transfer:</strong> account details are shown on your order confirmation page. Use your order number as the payment reference and send the deposit slip to <a href="mailto:<?= e($storeEmail) ?>"><?= e($storeEmail) ?></a> or WhatsApp us. Bank-transfer orders are dispatched once payment clears.</span></li>
                </ul>
            </div>

            <div class="info-card">
                <span class="info-card-icon"><?= icon('pin') ?></span>
                <h2>Collection</h2>
                <p>You can collect your order from our offices by prior arrangement. Choose your normal delivery details at checkout and add a note that you would like to collect, or contact the sales desk so we can pack your order ready for pickup.</p>
                <p class="info-address"><?= icon('pin', 'icon-sm') ?> <span><?= e($storeAddress) ?></span></p>
            </div>

            <div class="info-card" id="returns">
                <span class="info-card-icon"><?= icon('rotate') ?></span>
                <h2>30-day returns policy</h2>
                <p>We want you to be confident in what you order. If something is not suitable, you can return it within <strong>30 days of delivery</strong>, provided it meets the conditions below.</p>
                <h3>What can be returned</h3>
                <ul class="check-list">
                    <li><?= icon('check', 'icon-sm') ?> <span>Unused items in their original, undamaged packaging with all fixings, labels and paperwork included.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span>Stock items in resalable condition. Bulk, special-order or cut-to-length items may not be returnable unless faulty.</span></li>
                </ul>
                <h3>What cannot be returned</h3>
                <ul class="check-list check-list-cross">
                    <li><?= icon('close', 'icon-sm') ?> <span>Items that have been used, fitted, drilled, cut, painted or modified.</span></li>
                    <li><?= icon('close', 'icon-sm') ?> <span>Items damaged after delivery through misuse, accident or incorrect installation.</span></li>
                    <li><?= icon('close', 'icon-sm') ?> <span>Special-order or non-stock products ordered specifically for your project (unless faulty).</span></li>
                </ul>
                <h3>Damaged or incorrect items</h3>
                <p>Please inspect your order on arrival. If an item is damaged in transit or we sent the wrong product, tell us within <strong>48 hours of delivery</strong> with your order number and clear photos. We will arrange a replacement or refund, including any delivery charges paid.</p>
                <h3>How to start a return</h3>
                <ol class="info-steps">
                    <li><strong>Contact us</strong> by phone, email or the <a href="<?= e(url('/contact')) ?>">contact form</a> with your order number and the item(s) you want to return.</li>
                    <li><strong>We confirm</strong> whether the return is approved and give you return instructions.</li>
                    <li><strong>Bring or send the item</strong> back to us in its original packaging. Return delivery is arranged by you unless the return is due to our error or a faulty product.</li>
                    <li><strong>Inspection &amp; refund:</strong> once we receive and inspect the item, we will refund the product price using your original payment method (cash or bank transfer) within 7 working days. Delivery fees are refunded only when the return is due to our error or a faulty item.</li>
                </ol>
            </div>
        </div>

        <aside class="info-side">
            <div class="contact-quote-panel info-cta-panel">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Need help with an order?</span>
                <h2>We’re one message away.</h2>
                <p>Have your order number ready and our team will help with delivery, returns or a replacement.</p>
                <div class="contact-quote-actions">
                    <?php if ($storeWhatsapp !== ''): ?>
                        <a class="btn btn-accent" href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> WhatsApp us</a>
                    <?php endif; ?>
                    <a class="btn btn-light-outline" href="<?= e(url('/contact')) ?>"><?= icon('mail', 'icon-sm') ?> Contact us</a>
                </div>
                <p class="contact-quote-note"><?= icon('phone', 'icon-xs') ?> <?= $storePhone !== '' ? '<a href="' . e($telHref) . '">' . e($storePhone) . '</a>' : 'Add phone in settings' ?></p>
            </div>

            <div class="contact-links-card">
                <h3>Related pages</h3>
                <div class="contact-links">
                    <a href="<?= e(url('/faq')) ?>"><?= icon('info', 'icon-sm') ?> <span>Frequently asked questions</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/contact')) ?>"><?= icon('phone', 'icon-sm') ?> <span>Contact the team</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/privacy')) ?>"><?= icon('shield', 'icon-sm') ?> <span>Privacy policy</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                </div>
            </div>
        </aside>
    </div>
</section>
