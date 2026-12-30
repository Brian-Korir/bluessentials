<?php
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$admin = admin_user();
$section = $adminSection ?? '';
$pageTitle = $pageTitle ?? 'Admin';
$initials = 'A';
if ($admin && !empty($admin['name'])) {
    $parts = preg_split('/\s+/', trim((string) $admin['name']));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}
$pendingCount = 0;
try {
    $pendingCount = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
} catch (Throwable $e) {
    $pendingCount = 0;
}
$unreadMessages = unread_message_count();
$adminNav = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => url('/admin'), 'icon' => 'dashboard', 'group' => 'Overview'],
    ['key' => 'orders', 'label' => 'Orders', 'href' => url('/admin/orders'), 'icon' => 'orders', 'group' => 'Overview', 'badge' => $pendingCount],
    ['key' => 'messages', 'label' => 'Messages', 'href' => url('/admin/messages'), 'icon' => 'inbox', 'group' => 'Overview', 'badge' => $unreadMessages],
    ['key' => 'products', 'label' => 'Products', 'href' => url('/admin/products'), 'icon' => 'package', 'group' => 'Catalogue'],
    ['key' => 'categories', 'label' => 'Categories', 'href' => url('/admin/categories'), 'icon' => 'grid', 'group' => 'Catalogue'],
    ['key' => 'settings', 'label' => 'Store settings', 'href' => url('/admin/settings'), 'icon' => 'settings', 'group' => 'Store'],
    ['key' => 'account', 'label' => 'My account', 'href' => url('/admin/account'), 'icon' => 'user', 'group' => 'Store'],
];
$lastGroup = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — Admin · <?= e($storeName) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0a1e37">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="admin-body">
<a class="skip-link" href="#adminContent">Skip to content</a>

<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation">
        <a class="admin-brand" href="<?= e(url('/admin')) ?>">
            <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="38" height="38">
            <span>
                <strong><?= e($storeName) ?></strong>
                <small>Store admin</small>
            </span>
        </a>

        <nav class="admin-nav">
            <?php foreach ($adminNav as $item): ?>
                <?php if ($item['group'] !== $lastGroup): ?>
                    <?php if ($lastGroup !== ''): ?></div><?php endif; ?>
                    <span class="admin-nav-label"><?= e($item['group']) ?></span>
                    <div class="admin-nav-group">
                    <?php $lastGroup = $item['group']; ?>
                <?php endif; ?>
                <a class="admin-nav-link<?= $section === $item['key'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>">
                    <?= icon($item['icon']) ?>
                    <span><?= e($item['label']) ?></span>
                    <?php if (!empty($item['badge'])): ?>
                        <span class="admin-nav-badge"><?= (int) $item['badge'] ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
            </div>
        </nav>

        <div class="admin-sidebar-foot">
            <a class="admin-side-link" href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> <span>View storefront</span></a>
            <form method="post" action="<?= e(url('/admin/logout')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="admin-side-link admin-signout"><?= icon('logout') ?> <span>Sign out</span></button>
            </form>
        </div>
    </aside>

    <div class="admin-overlay" data-admin-overlay hidden></div>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="icon-btn admin-menu-btn" data-admin-menu aria-label="Open admin menu" aria-controls="adminSidebar" aria-expanded="false"><?= icon('menu') ?></button>
            <div class="admin-topbar-title">
                <span class="admin-topbar-crumb">Admin <span>/</span> <?= e($pageTitle) ?></span>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <div class="admin-topbar-right">
                <a class="btn btn-outline btn-sm admin-topbar-store" href="<?= e(url('/')) ?>" target="_blank" rel="noopener" aria-label="View storefront"><?= icon('external', 'icon-sm') ?> <span>View store</span></a>
                <?php if ($admin): ?>
                    <div class="admin-user">
                        <span class="admin-avatar"><?= e($initials) ?></span>
                        <span class="admin-user-text">
                            <strong><?= e($admin['name']) ?></strong>
                            <small><?= e($admin['email']) ?></small>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </header>

        <main class="admin-content" id="adminContent">
            <?php
            $layoutAlerts = [];
            $layoutToasts = [];
            foreach (take_flashes() as $flash) {
                $type = in_array(($flash['type'] ?? ''), ['success', 'error', 'info'], true) ? $flash['type'] : 'info';
                $tier = $flash['tier'] ?? null;
                if ($tier === 'toast' || ($tier === null && $type !== 'error')) {
                    $layoutToasts[] = $flash;
                } else {
                    // Errors and any unconsumed inline/milestone flashes stay in the page flow.
                    $layoutAlerts[] = ['type' => $type, 'message' => (string) ($flash['message'] ?? '')];
                }
            }
            ?>
            <?php foreach ($layoutAlerts as $alert): ?>
                <div class="admin-alert admin-alert-<?= e($alert['type']) ?>" role="<?= $alert['type'] === 'error' ? 'alert' : 'status' ?>">
                    <?= $alert['type'] === 'success' ? icon('check-circle', 'icon-sm') : ($alert['type'] === 'error' ? icon('alert', 'icon-sm') : icon('info', 'icon-sm')) ?>
                    <span><?= e($alert['message']) ?></span>
                    <button type="button" class="admin-alert-close" data-dismiss-alert aria-label="Dismiss"><?= icon('close', 'icon-sm') ?></button>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<?php
$toasts = $layoutToasts;
$toastStackClass = 'toast-stack-admin';
require ROOT_PATH . '/views/partials/toasts.php';
?>

<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
