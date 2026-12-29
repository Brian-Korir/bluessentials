<?php
$storeName = (string) setting('store_name', 'BluEssentials Hardware');
$pageTitle = $pageTitle ?? null;
$metaDescription = $metaDescription ?? (string) setting('store_tagline', '');
$bodyClass = $bodyClass ?? '';
$noindex = $noindex ?? false;
$fullTitle = $pageTitle ? $pageTitle . ' — ' . $storeName : $storeName . ' — ' . setting('store_tagline', 'Trade hardware & fittings');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <?php if ($noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <meta name="theme-color" content="#0b1f3a">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="site-body <?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<main id="main">
    <?= $content ?>
</main>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>

<?php $toasts = take_flashes(); ?>
<?php if (!empty($toasts)): ?>
    <div class="toast-stack" id="toastStack" aria-live="polite" aria-atomic="false">
        <?php foreach ($toasts as $toast): ?>
            <?php $toastType = in_array($toast['type'], ['success', 'error', 'info'], true) ? $toast['type'] : 'info'; ?>
            <div class="toast toast-<?= e($toastType) ?>" role="status" data-toast>
                <span class="toast-icon">
                    <?= $toastType === 'success' ? icon('check-circle') : ($toastType === 'error' ? icon('alert') : icon('info')) ?>
                </span>
                <p><?= e($toast['message']) ?></p>
                <button type="button" class="toast-close" data-toast-close aria-label="Dismiss notification"><?= icon('close') ?></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
