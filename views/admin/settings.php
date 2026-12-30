<?php
/** @var array $values */
/** @var array $errors */
$errClass = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
$errMsg = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error">' . icon('alert', 'icon-xs') . ' ' . e($errors[$key]) . '</p>' : '';
};
?>

<form method="post" action="<?= e(url('/admin/settings')) ?>" class="admin-form settings-form" novalidate>
    <?= csrf_field() ?>

    <?php if (!empty($errors)): ?>
        <div class="admin-alert admin-alert-error" role="alert">
            <?= icon('alert', 'icon-sm') ?>
            <span>Settings were not saved. Please fix the <?= count($errors) ?> highlighted field<?= count($errors) === 1 ? '' : 's' ?> below.</span>
        </div>
    <?php endif; ?>

    <div class="settings-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Store details</h2>
                    <p>How customers see and contact your business.</p>
                </div>
            </div>
            <div class="form-grid">
                <div class="field field-full<?= e($errClass('store_name')) ?>">
                    <label for="store_name">Store name <span class="req">*</span></label>
                    <input type="text" id="store_name" name="store_name" value="<?= e($values['store_name']) ?>" maxlength="120" required>
                    <?= $errMsg('store_name') ?>
                </div>
                <div class="field field-full<?= e($errClass('store_tagline')) ?>">
                    <label for="store_tagline">Tagline</label>
                    <input type="text" id="store_tagline" name="store_tagline" value="<?= e($values['store_tagline']) ?>" maxlength="255" placeholder="Short line describing your store">
                    <?= $errMsg('store_tagline') ?>
                </div>
                <div class="field<?= e($errClass('store_email')) ?>">
                    <label for="store_email">Email address <span class="req">*</span></label>
                    <input type="email" id="store_email" name="store_email" value="<?= e($values['store_email']) ?>" maxlength="190" required>
                    <?= $errMsg('store_email') ?>
                </div>
                <div class="field<?= e($errClass('store_phone')) ?>">
                    <label for="store_phone">Sales phone number</label>
                    <input type="text" id="store_phone" name="store_phone" value="<?= e($values['store_phone']) ?>" maxlength="60" placeholder="+254 712 000 000">
                    <p class="field-hint">Shown in the header, footer and product pages as the main sales line.</p>
                    <?= $errMsg('store_phone') ?>
                </div>
                <div class="field<?= e($errClass('store_phone_alt')) ?>">
                    <label for="store_phone_alt">Enquiries phone number</label>
                    <input type="text" id="store_phone_alt" name="store_phone_alt" value="<?= e($values['store_phone_alt']) ?>" maxlength="60" placeholder="+254 741 000 000">
                    <p class="field-hint">Secondary line shown on the contact and about pages.</p>
                    <?= $errMsg('store_phone_alt') ?>
                </div>
                <div class="field<?= e($errClass('store_whatsapp')) ?>">
                    <label for="store_whatsapp">WhatsApp number</label>
                    <input type="text" id="store_whatsapp" name="store_whatsapp" value="<?= e($values['store_whatsapp']) ?>" maxlength="20" placeholder="254712345678" inputmode="numeric">
                    <p class="field-hint">Digits only, including country code — used for wa.me links.</p>
                    <?= $errMsg('store_whatsapp') ?>
                </div>
                <div class="field<?= e($errClass('store_hours')) ?>">
                    <label for="store_hours">Opening hours</label>
                    <input type="text" id="store_hours" name="store_hours" value="<?= e($values['store_hours']) ?>" maxlength="120" placeholder="Mon – Sat · 8:00 AM – 6:00 PM">
                    <?= $errMsg('store_hours') ?>
                </div>
                <div class="field field-full<?= e($errClass('store_address')) ?>">
                    <label for="store_address">Store / warehouse address</label>
                    <input type="text" id="store_address" name="store_address" value="<?= e($values['store_address']) ?>" maxlength="255">
                    <?= $errMsg('store_address') ?>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Currency, delivery &amp; stock</h2>
                    <p>Applied across the storefront and at checkout.</p>
                </div>
            </div>
            <div class="form-grid">
                <div class="field<?= e($errClass('currency_code')) ?>">
                    <label for="currency_code">Currency code <span class="req">*</span></label>
                    <input type="text" id="currency_code" name="currency_code" value="<?= e($values['currency_code']) ?>" maxlength="10" required>
                    <?= $errMsg('currency_code') ?>
                </div>
                <div class="field<?= e($errClass('currency_symbol')) ?>">
                    <label for="currency_symbol">Currency symbol <span class="req">*</span></label>
                    <input type="text" id="currency_symbol" name="currency_symbol" value="<?= e($values['currency_symbol']) ?>" maxlength="10" required>
                    <?= $errMsg('currency_symbol') ?>
                </div>
                <div class="field<?= e($errClass('shipping_flat_rate')) ?>">
                    <label for="shipping_flat_rate">Flat delivery fee</label>
                    <div class="input-prefix input-prefix-short">
                        <span><?= e($values['currency_symbol']) ?></span>
                        <input type="number" id="shipping_flat_rate" name="shipping_flat_rate" value="<?= e($values['shipping_flat_rate']) ?>" min="0" step="0.01" inputmode="decimal" required>
                    </div>
                    <p class="field-hint">Charged on orders below the free-delivery threshold.</p>
                    <?= $errMsg('shipping_flat_rate') ?>
                </div>
                <div class="field<?= e($errClass('free_shipping_threshold')) ?>">
                    <label for="free_shipping_threshold">Free delivery from</label>
                    <div class="input-prefix input-prefix-short">
                        <span><?= e($values['currency_symbol']) ?></span>
                        <input type="number" id="free_shipping_threshold" name="free_shipping_threshold" value="<?= e($values['free_shipping_threshold']) ?>" min="0" step="0.01" inputmode="decimal" required>
                    </div>
                    <p class="field-hint">Set to 0 to make delivery free on every order.</p>
                    <?= $errMsg('free_shipping_threshold') ?>
                </div>
                <div class="field field-full<?= e($errClass('low_stock_threshold')) ?>">
                    <label for="low_stock_threshold">Low stock threshold</label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="<?= e($values['low_stock_threshold']) ?>" min="0" step="1" inputmode="numeric" required>
                    <p class="field-hint">Products at or below this quantity are flagged as low stock on product pages and in the dashboard.</p>
                    <?= $errMsg('low_stock_threshold') ?>
                </div>
            </div>
        </div>

        <div class="panel settings-panel-wide">
            <div class="panel-head">
                <div>
                    <h2>Storefront content</h2>
                    <p>Text shown in the announcement bar and homepage hero.</p>
                </div>
            </div>
            <div class="form-grid">
                <div class="field<?= e($errClass('hero_eyebrow')) ?>">
                    <label for="hero_eyebrow">Hero eyebrow</label>
                    <input type="text" id="hero_eyebrow" name="hero_eyebrow" value="<?= e($values['hero_eyebrow']) ?>" maxlength="120" placeholder="Construction journey re-imagined">
                    <?= $errMsg('hero_eyebrow') ?>
                </div>
                <div class="field<?= e($errClass('hero_title')) ?>">
                    <label for="hero_title">Hero headline</label>
                    <input type="text" id="hero_title" name="hero_title" value="<?= e($values['hero_title']) ?>" maxlength="160">
                    <p class="field-hint">Use a full stop and a space to split the headline across two lines. The second sentence is highlighted.</p>
                    <?= $errMsg('hero_title') ?>
                </div>
                <div class="field field-full<?= e($errClass('hero_subtitle')) ?>">
                    <label for="hero_subtitle">Hero paragraph</label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="3" maxlength="600"><?= e($values['hero_subtitle']) ?></textarea>
                    <?= $errMsg('hero_subtitle') ?>
                </div>
                <div class="field field-full<?= e($errClass('announcement')) ?>">
                    <label for="announcement">Announcement bar</label>
                    <textarea id="announcement" name="announcement" rows="2" maxlength="255" placeholder="Leave blank to hide the announcement bar"><?= e($values['announcement']) ?></textarea>
                    <p class="field-hint">Appears at the very top of every storefront page. Leave blank to hide it.</p>
                    <?= $errMsg('announcement') ?>
                </div>
            </div>
        </div>

        <div class="panel settings-panel-wide">
            <div class="panel-head">
                <div>
                    <h2>Bank transfer details</h2>
                    <p>Shown on the order confirmation page when a customer chooses bank transfer.</p>
                </div>
            </div>
            <div class="form-grid">
                <div class="field<?= e($errClass('bank_name')) ?>">
                    <label for="bank_name">Bank name</label>
                    <input type="text" id="bank_name" name="bank_name" value="<?= e($values['bank_name']) ?>" maxlength="120">
                    <?= $errMsg('bank_name') ?>
                </div>
                <div class="field<?= e($errClass('bank_branch')) ?>">
                    <label for="bank_branch">Branch</label>
                    <input type="text" id="bank_branch" name="bank_branch" value="<?= e($values['bank_branch']) ?>" maxlength="120">
                    <?= $errMsg('bank_branch') ?>
                </div>
                <div class="field<?= e($errClass('bank_account_name')) ?>">
                    <label for="bank_account_name">Account name</label>
                    <input type="text" id="bank_account_name" name="bank_account_name" value="<?= e($values['bank_account_name']) ?>" maxlength="160">
                    <?= $errMsg('bank_account_name') ?>
                </div>
                <div class="field<?= e($errClass('bank_account_number')) ?>">
                    <label for="bank_account_number">Account number</label>
                    <input type="text" id="bank_account_number" name="bank_account_number" value="<?= e($values['bank_account_number']) ?>" maxlength="60">
                    <?= $errMsg('bank_account_number') ?>
                </div>
                <div class="field field-full<?= e($errClass('bank_instructions')) ?>">
                    <label for="bank_instructions">Payment instructions</label>
                    <textarea id="bank_instructions" name="bank_instructions" rows="3" maxlength="1000"><?= e($values['bank_instructions']) ?></textarea>
                    <?= $errMsg('bank_instructions') ?>
                </div>
            </div>
            <div class="inline-alert inline-alert-info">
                <?= icon('info', 'icon-sm') ?>
                <p>Update these details before accepting bank-transfer orders — the seeded Equity Bank account number (<code>0000 0000 0000 00</code>) is a placeholder, not a live account.</p>
            </div>
        </div>
    </div>

    <div class="settings-savebar">
        <p><?= icon('info', 'icon-sm') ?> Changes go live across the storefront as soon as you save.</p>
        <button type="submit" class="btn btn-primary btn-lg"><?= icon('check', 'icon-sm') ?> Save settings</button>
    </div>
</form>
