<?php
$threshold = (float) setting('free_shipping_threshold', 15000);
$flatRate = (float) setting('shipping_flat_rate', 500);
$storeEmail = (string) setting('store_email', 'info@blueessentials.co.ke');
$storePhone = (string) setting('store_phone', '');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$waText = rawurlencode('Hello Blue Essentials, I have a question:');
?>

<section class="page-head page-head-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">FAQ</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Help centre</span>
                <h1>Frequently asked questions</h1>
                <p>Straight answers about ordering, stock, payment, delivery and returns at Blue Essentials Ltd.</p>
            </div>
        </div>
    </div>
</section>

<section class="section info-section">
    <div class="container info-layout">
        <div class="info-main">
            <div class="contact-faq faq-page-card">
                <h2>Ordering &amp; products</h2>

                <details class="faq-item" open>
                    <summary>Do I need an account to place an order? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>No account is needed. Add the products you want to your cart and complete checkout as a guest. We only ask for the details needed to confirm and deliver your order.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>How do I know a product is in stock? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Every product card and product page shows <strong>Available</strong> (the quantity we currently hold) and <strong>Units sold</strong>. If an item is out of stock, the add-to-cart button is disabled — send us a message and we will tell you when the next batch lands or help you find an alternative.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Are the prices shown per piece, pair, box or metre? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Each price is shown with its selling unit, for example “/ pair”, “/ box (500 pcs)” or “/ length”. Check the “Sold as” line in the product’s Specifications tab if you are unsure how many pieces are in a pack.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I order by phone, WhatsApp or email? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Yes. Use the <a href="<?= e(url('/contact')) ?>">contact page</a>, email <a href="mailto:<?= e($storeEmail) ?>"><?= e($storeEmail) ?></a>, or call the sales line<?= $storePhone !== '' ? ' on <a href="tel:' . e(preg_replace('/[^0-9+]/', '', $storePhone)) . '">' . e($storePhone) . '</a>' : '' ?>. The contact form also lands directly in our sales inbox.</p>
                    </div>
                </details>

                <h2>Pricing &amp; payment</h2>

                <details class="faq-item">
                    <summary>How can I pay for my order? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>You can pay <strong>cash on delivery</strong> or by <strong>bank transfer</strong>. No card or online payment is taken on this website. If you choose bank transfer, the account details are shown on your order confirmation page — use your order number as the payment reference and we confirm the order once payment clears.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Do you offer better prices for bulk or project orders? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Yes. We price volume and project orders individually so larger quantities get a better rate. Send your list and quantities through the <a href="<?= e(url('/contact')) ?>">trade desk</a> and we will put a quote together for you.</p>
                    </div>
                </details>

                <h2>Delivery, returns &amp; support</h2>

                <details class="faq-item">
                    <summary>How much is delivery, and how long does it take? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Delivery is a flat <?= e(money($flatRate)) ?> on orders below <?= e(money($threshold)) ?>, and free on orders of <?= e(money($threshold)) ?> or more. Within Nairobi we aim for 1 – 2 business days after the order is confirmed; other towns usually take 2 – 5 business days. We contact you to confirm the delivery window for your location. See <a href="<?= e(url('/delivery-returns')) ?>">Delivery &amp; returns</a> for the full details.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>What is your returns policy? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Unused items in their original packaging can be returned within 30 days of delivery. If an item arrives damaged or incorrect, tell us within 48 hours with photos and we will arrange a replacement or refund. Full conditions are on the <a href="<?= e(url('/delivery-returns')) ?>">Delivery &amp; returns</a> page.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I collect my order from your offices? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Yes — by prior arrangement. Choose your normal delivery details at checkout and add a note that you would like to collect, or contact the sales desk. We will confirm when your order is packed and ready for collection from Crystal Complex, Karuguru Road, off Eastern Bypass, Nairobi.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>What if an item I need is not listed? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Ask us. We regularly source additional fasteners, fixings, fittings and accessories for projects. Share the specification or a photo and we will tell you whether we can supply it and how long it will take.</p>
                    </div>
                </details>
            </div>
        </div>

        <aside class="info-side">
            <div class="contact-quote-panel info-cta-panel">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Still need help?</span>
                <h2>Talk to the sales desk.</h2>
                <p>Our team can confirm stock, match a fitting from a photo and put together a quote for your project list.</p>
                <div class="contact-quote-actions">
                    <?php if ($storeWhatsapp !== ''): ?>
                        <a class="btn btn-accent" href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> WhatsApp us</a>
                    <?php endif; ?>
                    <a class="btn btn-light-outline" href="<?= e(url('/contact')) ?>"><?= icon('mail', 'icon-sm') ?> Send a message</a>
                </div>
            </div>

            <div class="contact-links-card">
                <h3>Helpful pages</h3>
                <div class="contact-links">
                    <a href="<?= e(url('/delivery-returns')) ?>"><?= icon('truck', 'icon-sm') ?> <span>Delivery &amp; returns</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/contact')) ?>"><?= icon('phone', 'icon-sm') ?> <span>Contact the team</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/about')) ?>"><?= icon('info', 'icon-sm') ?> <span>About Blue Essentials</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/privacy')) ?>"><?= icon('shield', 'icon-sm') ?> <span>Privacy policy</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                </div>
            </div>
        </aside>
    </div>
</section>
