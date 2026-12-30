<?php
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$storeEmail = (string) setting('store_email', 'info@blueessentials.co.ke');
$storePhone = (string) setting('store_phone', '');
$storeAddress = (string) setting('store_address', 'Crystal Complex, Karuguru Road, Off Eastern Bypass, Nairobi, Kenya');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$waText = rawurlencode('Hello Blue Essentials, I have a privacy question:');
$updated = date('F Y');
?>

<section class="page-head page-head-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">Privacy policy</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Your information</span>
                <h1>Privacy policy</h1>
                <p>How <?= e($storeName) ?> collects, uses and protects the information you share with us.</p>
            </div>
        </div>
    </div>
</section>

<section class="section info-section">
    <div class="container info-layout">
        <div class="info-main">
            <div class="info-card">
                <p class="info-updated"><?= icon('clock', 'icon-xs') ?> Last updated: <?= e($updated) ?></p>
                <h2>1. Who we are</h2>
                <p><?= e($storeName) ?> (“we”, “us”, “our”) is a Kenyan enterprise based in Nairobi that imports and supplies fasteners, fixings, fittings and accessories. This policy explains how we handle personal information when you use this website, contact us or place an order.</p>
                <ul class="info-contact-list">
                    <li><?= icon('pin', 'icon-sm') ?> <span><?= e($storeAddress) ?></span></li>
                    <?php if ($storeEmail !== ''): ?><li><?= icon('mail', 'icon-sm') ?> <a href="mailto:<?= e($storeEmail) ?>"><?= e($storeEmail) ?></a></li><?php endif; ?>
                    <?php if ($storePhone !== ''): ?><li><?= icon('phone', 'icon-sm') ?> <span><?= e($storePhone) ?></span></li><?php endif; ?>
                </ul>

                <h2>2. Information we collect</h2>
                <ul class="check-list">
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Order details:</strong> your name, email address, phone number, delivery address, town or city, order notes and the items you order.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Contact form details:</strong> your name, email address, optional phone number, subject and message when you use our contact form.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span><strong>Site usage &amp; session data:</strong> a session cookie that keeps your cart, checkout progress and staff login working. Like most web servers, our hosting may also record basic technical data such as IP address, browser type and pages visited for security and troubleshooting.</span></li>
                </ul>
                <p>We do not collect card or mobile money details on this website, and we do not run third-party advertising trackers.</p>

                <h2>3. How we use your information</h2>
                <ul class="check-list">
                    <li><?= icon('check', 'icon-sm') ?> <span>Confirming, packing, delivering and supporting your orders.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span>Responding to your enquiries, quotations and return requests.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span>Keeping internal records of orders, payments and customer communications.</span></li>
                    <li><?= icon('check', 'icon-sm') ?> <span>Protecting our website and staff area against fraud, abuse and unauthorised access.</span></li>
                </ul>
                <p>We do not sell or rent your personal information, and we do not add you to marketing lists without your consent.</p>

                <h2>4. When we share information</h2>
                <p>We only share the details needed to run our service: with delivery and courier partners to get your order to you, with our bank or payment providers to confirm bank transfers, and with professional advisers or authorities where the law requires it. Anyone handling your data on our behalf is expected to keep it confidential and use it only for the agreed purpose.</p>

                <h2>5. Cookies &amp; sessions</h2>
                <p>This website uses a single essential PHP session cookie to remember your shopping cart, checkout progress and, for staff, a signed-in admin session. We do not use advertising or analytics cookies. You can clear cookies in your browser at any time; doing so will empty your cart and sign you out.</p>

                <h2>6. Storage, security &amp; retention</h2>
                <p>Your information is stored on our own systems and those of our hosting provider. We use reasonable technical and organisational safeguards, including password-protected staff access and restricted database permissions, to protect it. We keep order and message records only for as long as needed to fulfil orders, handle returns and meet legal or accounting obligations, then delete or anonymise them.</p>

                <h2>7. Your rights</h2>
                <p>Under Kenya’s Data Protection Act, 2019 you have the right to be informed about how your data is used, to access the personal information we hold about you, to ask us to correct inaccurate information, to request deletion where it is no longer needed, and to object to certain processing. To make a request, contact us at <a href="mailto:<?= e($storeEmail) ?>"><?= e($storeEmail) ?></a>. We may need to verify your identity before acting. You also have the right to complain to the Office of the Data Protection Commissioner (ODPC) in Kenya.</p>

                <h2>8. Changes to this policy</h2>
                <p>We may update this policy from time to time, for example if we add new features or change how orders are processed. The “Last updated” date at the top of this page shows when it was last revised.</p>
            </div>
        </div>

        <aside class="info-side">
            <div class="contact-quote-panel info-cta-panel">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Questions about your data?</span>
                <h2>Get in touch.</h2>
                <p>We are happy to explain what information we hold and help with any privacy request.</p>
                <div class="contact-quote-actions">
                    <?php if ($storeEmail !== ''): ?>
                        <a class="btn btn-accent" href="mailto:<?= e($storeEmail) ?>"><?= icon('mail', 'icon-sm') ?> Email us</a>
                    <?php endif; ?>
                    <a class="btn btn-light-outline" href="<?= e(url('/contact')) ?>"><?= icon('chat', 'icon-sm') ?> Contact form</a>
                </div>
                <?php if ($storeWhatsapp !== ''): ?>
                    <p class="contact-quote-note"><?= icon('chat', 'icon-xs') ?> <a href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">WhatsApp us</a></p>
                <?php endif; ?>
            </div>

            <div class="contact-links-card">
                <h3>Related pages</h3>
                <div class="contact-links">
                    <a href="<?= e(url('/faq')) ?>"><?= icon('info', 'icon-sm') ?> <span>Frequently asked questions</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/delivery-returns')) ?>"><?= icon('truck', 'icon-sm') ?> <span>Delivery &amp; returns</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <a href="<?= e(url('/contact')) ?>"><?= icon('phone', 'icon-sm') ?> <span>Contact the team</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                </div>
            </div>
        </aside>
    </div>
</section>
