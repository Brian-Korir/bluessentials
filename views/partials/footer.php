<?php
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$storeTagline = (string) setting('store_tagline', 'Construction Journey Re-imagined.');
$storeEmail = (string) setting('store_email', 'info@blueessentials.co.ke');
$storePhone = (string) setting('store_phone', '');
$storePhoneAlt = (string) setting('store_phone_alt', '');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$storeAddress = (string) setting('store_address', '');
$storeHours = (string) setting('store_hours', '');
$footerCategories = nav_categories();
$currencyCode = (string) setting('currency_code', 'KES');
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhone);
$telAltHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhoneAlt);
?>
<div class="footer-cta-wrap">
    <div class="container">
        <div class="footer-cta">
            <div class="footer-cta-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Trade desk</span>
                <h2>Need a quote or a hard-to-find fitting?</h2>
                <p>Send us your list or a photo of the part. Our team will confirm availability, pricing and the fastest delivery option for your site.</p>
            </div>
            <div class="footer-cta-actions">
                <?php if ($storeWhatsapp !== ''): ?>
                    <a class="btn btn-accent btn-lg" href="https://wa.me/<?= e($storeWhatsapp) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> Chat on WhatsApp</a>
                <?php endif; ?>
                <a class="btn btn-light-outline btn-lg" href="<?= e(url('/contact')) ?>">Contact the team <?= icon('arrow-right', 'icon-sm') ?></a>
            </div>
        </div>
    </div>
</div>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand brand-light" href="<?= e(url('/')) ?>" aria-label="<?= e($storeName) ?> — home">
                    <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="44" height="44" class="brand-mark">
                    <span class="brand-text">
                        <strong><?= e($storeName) ?></strong>
                        <small>Fasteners · Fixings · Fittings</small>
                    </span>
                </a>
                <p class="footer-tagline"><?= e($storeTagline) ?></p>
                <p class="footer-blurb">A Kenyan enterprise based in Nairobi, importing and supplying leading fasteners, fixings, fittings and accessories to hardware retailers, project contractors and home developers.</p>
                <?php if ($storeWhatsapp !== ''): ?>
                    <a class="footer-wa" href="https://wa.me/<?= e($storeWhatsapp) ?>" target="_blank" rel="noopener"><?= icon('chat', 'icon-sm') ?> WhatsApp us</a>
                <?php endif; ?>
            </div>

            <div class="footer-col">
                <h4>Shop</h4>
                <ul>
                    <li><a href="<?= e(url('/shop')) ?>">All products</a></li>
                    <?php foreach ($footerCategories as $cat): ?>
                        <li><a href="<?= e(url('/shop?category=' . urlencode($cat['slug']))) ?>"><?= e($cat['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Information</h4>
                <ul>
                    <li><a href="<?= e(url('/about')) ?>">About us</a></li>
                    <li><a href="<?= e(url('/contact')) ?>">Contact us</a></li>
                    <li><a href="<?= e(url('/faq')) ?>">Frequently asked questions</a></li>
                    <li><a href="<?= e(url('/delivery-returns')) ?>">Delivery &amp; returns</a></li>
                    <li><a href="<?= e(url('/privacy')) ?>">Privacy policy</a></li>
                    <li><a href="<?= e(url('/admin/login')) ?>">Staff login</a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact">
                <h4>Get in touch</h4>
                <ul>
                    <?php if ($storeAddress !== ''): ?>
                        <li><?= icon('pin', 'icon-sm') ?><span><?= e($storeAddress) ?></span></li>
                    <?php endif; ?>
                    <?php if ($storePhone !== ''): ?>
                        <li><?= icon('phone', 'icon-sm') ?><span><a href="<?= e($telHref) ?>"><?= e($storePhone) ?></a> <small class="footer-phone-tag">Sales</small></span></li>
                    <?php endif; ?>
                    <?php if ($storePhoneAlt !== ''): ?>
                        <li><?= icon('phone', 'icon-sm') ?><span><a href="<?= e($telAltHref) ?>"><?= e($storePhoneAlt) ?></a> <small class="footer-phone-tag">Enquiries</small></span></li>
                    <?php endif; ?>
                    <?php if ($storeEmail !== ''): ?>
                        <li><?= icon('mail', 'icon-sm') ?><a href="mailto:<?= e($storeEmail) ?>"><?= e($storeEmail) ?></a></li>
                    <?php endif; ?>
                    <?php if ($storeHours !== ''): ?>
                        <li><?= icon('clock', 'icon-sm') ?><span><?= e($storeHours) ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e($storeName) ?>. All rights reserved.</p>
            <div class="footer-badges">
                <span class="footer-badge"><?= icon('cash', 'icon-xs') ?> Cash on delivery</span>
                <span class="footer-badge"><?= icon('bank', 'icon-xs') ?> Bank transfer</span>
                <span class="footer-badge"><?= icon('rotate', 'icon-xs') ?> 30-day returns</span>
                <span class="footer-badge"><?= e($currencyCode) ?> pricing</span>
            </div>
            <a class="footer-top" href="#" data-back-to-top><?= icon('arrow-right', 'icon-xs') ?> Back to top</a>
        </div>
    </div>
</footer>
