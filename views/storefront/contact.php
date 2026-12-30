<?php
/** @var array $old */
/** @var array $errors */
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$storeEmail = (string) setting('store_email', 'info@blueessentials.co.ke');
$storePhone = (string) setting('store_phone', '');
$storePhoneAlt = (string) setting('store_phone_alt', '');
$storeWhatsapp = preg_replace('/[^0-9]/', '', (string) setting('store_whatsapp', ''));
$storeAddress = (string) setting('store_address', '');
$storeHours = (string) setting('store_hours', '');
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhone);
$telAltHref = 'tel:' . preg_replace('/[^0-9+]/', '', $storePhoneAlt);
$waText = rawurlencode('Hello ' . $storeName . ', I would like a quote. Here is my list:');
$mailSubject = rawurlencode('Quote request — fasteners, fixings & fittings');
$fieldClass = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
$errMsg = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error" id="' . e($key) . '-error">' . icon('alert', 'icon-xs') . ' ' . e($errors[$key]) . '</p>' : '';
};
$invalidAttr = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . e($key) . '-error"' : '';
};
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
                <p>Questions about a product, a bulk order or delivery to your site? Reach the Blue Essentials team through whichever channel suits you.</p>
            </div>
        </div>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-cards">
            <div class="contact-card">
                <span class="contact-card-icon"><?= icon('phone') ?></span>
                <span class="contact-card-label">Sales line</span>
                <?php if ($storePhone !== ''): ?>
                    <a class="contact-card-value" href="<?= e($telHref) ?>"><?= e($storePhone) ?></a>
                <?php else: ?>
                    <span class="contact-card-value">Add phone in settings</span>
                <?php endif; ?>
                <p>Orders, stock checks and project quotes. <?= e($storeHours !== '' ? $storeHours : 'Speak to us during business hours.') ?></p>
            </div>

            <div class="contact-card">
                <span class="contact-card-icon"><?= icon('headset') ?></span>
                <span class="contact-card-label">Enquiries line</span>
                <?php if ($storePhoneAlt !== ''): ?>
                    <a class="contact-card-value" href="<?= e($telAltHref) ?>"><?= e($storePhoneAlt) ?></a>
                <?php else: ?>
                    <span class="contact-card-value">Add enquiries phone in settings</span>
                <?php endif; ?>
                <p>General questions, accounts and after-sales support.</p>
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
                <span class="contact-card-icon contact-card-icon-wa"><?= icon('chat') ?></span>
                <span class="contact-card-label">WhatsApp</span>
                <?php if ($storeWhatsapp !== ''): ?>
                    <a class="contact-card-value" href="https://wa.me/<?= e($storeWhatsapp) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">Chat with the team</a>
                <?php else: ?>
                    <span class="contact-card-value">Add WhatsApp in settings</span>
                <?php endif; ?>
                <p>Send a photo of the part or your project list for a quick response.</p>
            </div>
        </div>

        <div class="contact-layout">
            <div class="contact-form-card" id="contact-form">
                <?php $contactMilestones = take_flashes('milestone'); ?>
                <?php if (!empty($contactMilestones)): ?>
                    <?php $milestone = $contactMilestones[0]; ?>
                    <div class="confirmation-state contact-confirmation" role="status">
                        <span class="confirmation-icon" aria-hidden="true"><?= icon('check') ?></span>
                        <span class="eyebrow"><span class="eyebrow-dot"></span> Message received</span>
                        <h2>Thanks — your message is with our team.</h2>
                        <p><?= e((string) $milestone['message']) ?></p>
                        <div class="confirmation-next">
                            <div class="confirmation-next-item">
                                <span class="next-step-num">1</span>
                                <div>
                                    <strong>We review your list</strong>
                                    <p>Our sales desk checks stock, pricing and delivery options for your site.</p>
                                </div>
                            </div>
                            <div class="confirmation-next-item">
                                <span class="next-step-num">2</span>
                                <div>
                                    <strong>We get back to you</strong>
                                    <p>Expect a reply by phone, WhatsApp or email during business hours.</p>
                                </div>
                            </div>
                        </div>
                        <div class="confirmation-actions">
                            <a class="btn btn-outline" href="<?= e(url('/contact')) ?>">Send another message</a>
                            <a class="btn btn-primary" href="<?= e(url('/shop')) ?>">Continue shopping <?= icon('arrow-right', 'icon-sm') ?></a>
                        </div>
                    </div>
                <?php else: ?>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Send a message</span>
                <h2>Tell us what you need.</h2>
                <p class="contact-form-intro">Fill in the form and our team will get back to you during business hours. Messages go straight to the sales desk.</p>

                <?php if (!empty($errors)): ?>
                    <div class="inline-alert inline-alert-error contact-error-summary" role="alert">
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

                <form method="post" action="<?= e(url('/contact')) ?>#contact-form" class="contact-form" novalidate>
                    <?= csrf_field() ?>
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Leave this field blank</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid">
                        <div class="field<?= e($fieldClass('name')) ?>">
                            <label for="contactName">Your name <span class="req">*</span></label>
                            <input type="text" id="contactName" name="name" value="<?= e($old['name']) ?>" autocomplete="name" maxlength="150" placeholder="e.g. Jane Wanjiku" required<?= $invalidAttr('name') ?>>
                            <?= $errMsg('name') ?>
                        </div>
                        <div class="field<?= e($fieldClass('email')) ?>">
                            <label for="contactEmail">Email address <span class="req">*</span></label>
                            <input type="email" id="contactEmail" name="email" value="<?= e($old['email']) ?>" autocomplete="email" inputmode="email" maxlength="190" placeholder="you@example.com" required<?= $invalidAttr('email') ?>>
                            <?= $errMsg('email') ?>
                        </div>
                        <div class="field<?= e($fieldClass('phone')) ?>">
                            <label for="contactPhone">Phone number <span class="optional">(optional)</span></label>
                            <input type="tel" id="contactPhone" name="phone" value="<?= e($old['phone']) ?>" autocomplete="tel" inputmode="tel" maxlength="40" placeholder="0712 345 678"<?= $invalidAttr('phone') ?>>
                            <?= $errMsg('phone') ?>
                        </div>
                        <div class="field<?= e($fieldClass('subject')) ?>">
                            <label for="contactSubject">Subject <span class="req">*</span></label>
                            <input type="text" id="contactSubject" name="subject" value="<?= e($old['subject']) ?>" maxlength="150" placeholder="e.g. Quote for 500 gypsum screws" required<?= $invalidAttr('subject') ?>>
                            <?= $errMsg('subject') ?>
                        </div>
                        <div class="field field-full<?= e($fieldClass('message')) ?>">
                            <label for="contactMessage">Message <span class="req">*</span></label>
                            <textarea id="contactMessage" name="message" rows="6" maxlength="4000" placeholder="Tell us the products, sizes, quantities and delivery town — or paste your project list." required<?= $invalidAttr('message') ?>><?= e($old['message']) ?></textarea>
                            <?= $errMsg('message') ?>
                        </div>
                    </div>

                    <div class="contact-form-actions">
                        <button type="submit" class="btn btn-primary btn-lg"><?= icon('mail', 'icon-sm') ?> Send message</button>
                        <p class="contact-form-note"><?= icon('shield', 'icon-xs') ?> We only use your details to respond to this enquiry.</p>
                    </div>
                </form>
                <?php endif; ?>
            </div>

            <div class="contact-side">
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
                    <p class="contact-quote-note"><?= icon('clock', 'icon-xs') ?> Prefer to talk it through? Call sales<?= $storePhone !== '' ? ' on ' . e($storePhone) : '' ?>.</p>
                </div>

                <div class="contact-visit-card">
                    <span class="contact-card-icon"><?= icon('pin') ?></span>
                    <div>
                        <span class="contact-card-label">Visit us</span>
                        <strong class="contact-visit-address"><?= e($storeAddress !== '' ? $storeAddress : 'Add address in settings') ?></strong>
                        <?php if ($storeHours !== ''): ?>
                            <span class="contact-visit-hours"><?= icon('clock', 'icon-xs') ?> <?= e($storeHours) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact-links-card">
                    <h3>Looking for a quick answer?</h3>
                    <div class="contact-links">
                        <a href="<?= e(url('/faq')) ?>"><?= icon('info', 'icon-sm') ?> <span>Frequently asked questions</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                        <a href="<?= e(url('/delivery-returns')) ?>"><?= icon('truck', 'icon-sm') ?> <span>Delivery &amp; returns</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                        <a href="<?= e(url('/privacy')) ?>"><?= icon('shield', 'icon-sm') ?> <span>Privacy policy</span> <?= icon('arrow-right', 'icon-xs') ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
