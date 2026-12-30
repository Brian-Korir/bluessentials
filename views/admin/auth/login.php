<?php
/** @var int $lockedSeconds */
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$flashes = take_flashes();
?>
<div class="auth-shell">
    <section class="auth-showcase">
        <span class="auth-showcase-grid" aria-hidden="true"></span>
        <span class="auth-showcase-orb auth-orb-1" aria-hidden="true"></span>
        <span class="auth-showcase-orb auth-orb-2" aria-hidden="true"></span>

        <a class="brand brand-light auth-brand" href="<?= e(url('/')) ?>">
            <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="44" height="44" class="brand-mark">
            <span class="brand-text">
                <strong><?= e($storeName) ?></strong>
                <small>Fasteners, fixings, fittings &amp; accessories</small>
            </span>
        </a>

        <div class="auth-showcase-copy">
            <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Store operations</span>
            <h1>Run your store.<br>We’ll help keep the shelves tidy.</h1>
            <p>One clear dashboard for your catalogue, stock, orders and storefront settings.</p>

            <ul class="auth-feature-list">
                <li>
                    <span class="auth-feature-icon"><?= icon('package') ?></span>
                    <div><strong>Products &amp; stock</strong><small>Add products, upload images and keep quantities accurate.</small></div>
                </li>
                <li>
                    <span class="auth-feature-icon"><?= icon('orders') ?></span>
                    <div><strong>Orders in one place</strong><small>See new orders, update statuses and record payments.</small></div>
                </li>
                <li>
                    <span class="auth-feature-icon"><?= icon('settings') ?></span>
                    <div><strong>Store settings</strong><small>Update contact details, delivery rates and bank information.</small></div>
                </li>
            </ul>
        </div>

        <div class="auth-showcase-foot">&copy; <?= date('Y') ?> <?= e($storeName) ?> · Staff area</div>
    </section>

    <section class="auth-panel">
        <div class="auth-form-wrap">
            <a class="brand auth-mobile-brand" href="<?= e(url('/')) ?>">
                <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="40" height="40" class="brand-mark">
                <span class="brand-text">
                    <strong><?= e($storeName) ?></strong>
                    <small>Fasteners, fixings, fittings &amp; accessories</small>
                </span>
            </a>

            <span class="eyebrow"><span class="eyebrow-dot"></span> Secure staff area</span>
            <h2 class="auth-title">Welcome back</h2>
            <p class="auth-sub">Sign in to manage orders, products and store settings.</p>

            <?php foreach ($flashes as $flash): ?>
                <?php $type = in_array($flash['type'], ['success', 'error', 'info'], true) ? $flash['type'] : 'info'; ?>
                <div class="auth-alert auth-alert-<?= e($type) ?>" role="alert">
                    <?= $type === 'error' ? icon('alert', 'icon-sm') : ($type === 'success' ? icon('check-circle', 'icon-sm') : icon('info', 'icon-sm')) ?>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endforeach; ?>

            <?php if ($lockedSeconds > 0): ?>
                <div class="auth-alert auth-alert-error" role="alert">
                    <?= icon('clock', 'icon-sm') ?>
                    <span>Sign-in is paused for about <?= (int) ceil($lockedSeconds / 60) ?> minute(s) after too many attempts.</span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/admin/login')) ?>" class="auth-form" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="loginEmail">Email address</label>
                    <div class="input-with-icon">
                        <?= icon('mail', 'icon-sm') ?>
                        <input type="email" id="loginEmail" name="email" autocomplete="username" placeholder="you@blueessentials.co.ke" required autofocus>
                    </div>
                </div>
                <div class="field">
                    <label for="loginPassword">Password</label>
                    <div class="input-with-icon input-with-action">
                        <?= icon('lock', 'icon-sm') ?>
                        <input type="password" id="loginPassword" name="password" autocomplete="current-password" placeholder="Enter your password" required>
                        <button type="button" class="input-action" data-toggle-password="#loginPassword" aria-label="Show password"><?= icon('eye', 'icon-sm') ?></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block"<?= $lockedSeconds > 0 ? ' disabled' : '' ?>>Sign in to dashboard <?= icon('arrow-right', 'icon-sm') ?></button>
            </form>

            <?php if ((bool) config('debug')): ?>
                <div class="auth-demo">
                    <span class="auth-demo-icon"><?= icon('info', 'icon-sm') ?></span>
                    <div>
                        <strong>Demo access</strong>
                        <p>Email: <code>admin@blueessentials.co.ke</code><br>Password: <code>Admin@1234</code></p>
                    </div>
                </div>
            <?php endif; ?>

            <a class="auth-back" href="<?= e(url('/')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Back to storefront</a>
        </div>
    </section>
</div>
