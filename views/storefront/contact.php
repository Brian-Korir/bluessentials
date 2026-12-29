<?php
$storeName = (string) setting('store_name', 'BluEssentials Hardware');
$storeEmail = (string) setting('store_email', '');
$storePhone = (string) setting('store_phone', '');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$storeAddress = (string) setting('store_address', '');
$storeHours = (string) setting('store_hours', '');
$threshold = (float) setting('free_shipping_threshold', 15000);
$flatRate = (float) setting('shipping_flat_rate', 500);
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhone);
$waText = rawurlencode('Hello ' . $storeName . ', I would like a quote. Here is my list:');
$mailSubject = rawurlencode('Quote request — trade hardware');
?>

<section class="page-head page-head-contact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">Contact</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> We’re here to help</span>
                <h1>Let’s get your list sorted.</h1>
                <p>Questions about a product, a bulk order or delivery to your site? Reach the trade desk through whichever channel suits you.</p>
            </div>
        </div>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-cards">
            <div class="contact-card">
                <span class="contact-card-icon"><?= icon('phone') ?></span>
                <span class="contact-card-label">Call the trade desk</span>
                <?php if ($storePhone !== ''): ?>
                    <a class="contact-card-value" href="<?= e($telHref) ?>"><?= e($storePhone) ?></a>
                <?php else: ?>
                    <span class="contact-card-value">Add phone in settings</span>
                <?php endif; ?>
                <p><?= e($storeHours !== '' ? $storeHours : 'Speak to us during business hours.') ?></p>
            </div>

            <div class="contact-card">
                <span class="contact-card-icon contact-card-icon-wa"><?= icon('chat') ?></span>
                <span class="contact-card-label">WhatsApp</span>
                <?php if ($storeWhatsapp !== ''): ?>
                    <a class="contact-card-value" href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">Chat with our team</a>
                <?php else: ?>
                    <span class="contact-card-value">Add WhatsApp in settings</span>
                <?php endif; ?>
                <p>Send a photo of the part or your project list for a quick response.</p>
            </div>

            <div class="contact-card">
                <span class="contact-card-icon"><?= icon('mail') ?></span>
                <span class="contact-card-label">Email us</span>
                <?php if ($storeEmail !== ''): ?>
                    <a class="contact-card-value" href="mailto:<?= e($storeEmail) ?>?subject=<?= e($mailSubject) ?>"><?= e($storeEmail) ?></a>
                <?php else: ?>
                    <span class="contact-card-value">Add email in settings</span>
                <?php endif; ?>
                <p>Best for purchase lists, quotations and invoices.</p>
            </div>

            <div class="contact-card">
                <span class="contact-card-icon"><?= icon('pin') ?></span>
                <span class="contact-card-label">Visit the store</span>
                <span class="contact-card-value contact-card-value-sm"><?= e($storeAddress !== '' ? $storeAddress : 'Add address in settings') ?></span>
                <p><?= e($storeHours !== '' ? $storeHours : 'Our team will be glad to help you find what you need.') ?></p>
            </div>
        </div>

        <div class="contact-layout">
            <div class="contact-quote-panel">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Trade &amp; bulk enquiries</span>
                <h2>Planning a project or buying in volume?</h2>
                <p>Send us your list and we’ll come back with availability, volume-friendly pricing and the best delivery option for your site.</p>
                <ul class="check-list check-list-light">
                    <li><?= icon('check', 'icon-sm') ?> Product names, sizes or photos of the parts you need</li>
                    <li><?= icon('check', 'icon-sm') ?> Quantities per item — a rough estimate is fine to start</li>
                    <li><?= icon('check', 'icon-sm') ?> Delivery town, site address and required date</li>
                </ul>
                <div class="contact-quote-actions">
                    <?php if ($storeWhatsapp !== ''): ?>
                        <a class="btn btn-accent btn-lg" href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> WhatsApp your list</a>
                    <?php endif; ?>
                    <?php if ($storeEmail !== ''): ?>
                        <a class="btn btn-light-outline btn-lg" href="mailto:<?= e($storeEmail) ?>?subject=<?= e($mailSubject) ?>"><?= icon('mail', 'icon-sm') ?> Email a quote request</a>
                    <?php endif; ?>
                </div>
                <p class="contact-quote-note"><?= icon('clock', 'icon-xs') ?> Prefer to talk it through? Call us<?= $storePhone !== '' ? ' on ' . e($storePhone) : '' ?>.</p>
            </div>

            <div class="contact-faq">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Quick answers</span>
                <h2>Frequently asked questions</h2>

                <details class="faq-item" open>
                    <summary>How much is delivery, and how long does it take? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Delivery is a flat <?= e(money($flatRate)) ?> on orders below <?= e(money($threshold)) ?>, and free on orders of <?= e(money($threshold)) ?> or more. Once you place an order we contact you to confirm the delivery window for your location.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>How can I pay for my order? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>You can pay cash on delivery or by bank transfer. If you choose bank transfer, our account details are shown on your order confirmation page, along with your unique order number to use as the payment reference.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Do you offer better prices for bulk orders? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Yes. We price volume orders individually so that larger quantities get a better rate. Send your list and quantities through the trade desk and we’ll put a quote together for you.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>What if an item I need is not listed? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Ask us. We regularly source additional hardware and fittings for projects. Share the specification or a photo and we’ll tell you whether we can supply it and how long it will take.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I collect my order from your store? <span class="faq-plus"><?= icon('plus', 'icon-sm') ?></span></summary>
                    <div class="faq-answer">
                        <p>Yes — choose your normal delivery details at checkout and add a note that you would like to collect. We’ll confirm when your order is packed and ready, and you can pay on collection.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>
