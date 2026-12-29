<?php
/** @var int $code */
/** @var string $title */
/** @var string $message */
?>
<section class="section error-section">
    <div class="container">
        <div class="error-card">
            <span class="error-code"><?= (int) $code ?></span>
            <span class="eyebrow"><span class="eyebrow-dot"></span> <?= e($title) ?></span>
            <h1><?= $code === 404 ? 'We couldn’t find that page.' : ($code === 419 ? 'Your session timed out.' : 'Something went off-script.') ?></h1>
            <p><?= e($message) ?></p>
            <div class="error-actions">
                <a class="btn btn-primary btn-lg" href="<?= e(url('/')) ?>"><?= icon('home', 'icon-sm') ?> Back to home</a>
                <a class="btn btn-outline btn-lg" href="<?= e(url('/shop')) ?>">Browse products</a>
                <a class="btn btn-outline btn-lg" href="<?= e(url('/contact')) ?>">Contact us</a>
            </div>
        </div>
    </div>
</section>
