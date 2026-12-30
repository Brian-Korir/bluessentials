<?php
/** @var array $user */
/** @var array $errors */
$errClass = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
$errMsg = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error">' . icon('alert', 'icon-xs') . ' ' . e($errors[$key]) . '</p>' : '';
};
$parts = preg_split('/\s+/', trim((string) $user['name']));
$initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
?>

<div class="admin-page-head">
    <p class="admin-page-count">Manage your admin profile and keep your account secure.</p>
</div>

<?php foreach (take_flashes('milestone') as $milestone): ?>
    <div class="confirmation-state admin-confirmation" role="status">
        <span class="confirmation-icon" aria-hidden="true"><?= icon('check') ?></span>
        <div class="confirmation-body">
            <span class="eyebrow"><span class="eyebrow-dot"></span> Account secured</span>
            <h3><?= e((string) $milestone['message']) ?></h3>
            <p>Your new password is active. You’re still signed in on this device — use your new password next time you sign in.</p>
        </div>
    </div>
<?php endforeach; ?>

<div class="account-grid">
    <div class="panel account-profile">
        <div class="account-avatar"><?= e($initials) ?></div>
        <h2><?= e($user['name']) ?></h2>
        <p class="account-role">Store administrator</p>
        <ul class="account-meta">
            <li><span><?= icon('mail', 'icon-sm') ?> Email</span><strong><?= e($user['email']) ?></strong></li>
            <li><span><?= icon('clock', 'icon-sm') ?> Member since</span><strong><?= e(format_date($user['created_at'], 'd M Y')) ?></strong></li>
            <li><span><?= icon('shield', 'icon-sm') ?> Access level</span><strong>Full store access</strong></li>
        </ul>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Change password</h2>
                <p>Use at least 8 characters, including a letter and a number. You’ll stay signed in after changing it.</p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="admin-alert admin-alert-error" role="alert">
                <?= icon('alert', 'icon-sm') ?>
                <span>Your password was not changed. Please fix the highlighted field<?= count($errors) === 1 ? '' : 's' ?>.</span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/admin/account')) ?>" class="admin-form" novalidate>
            <?= csrf_field() ?>
            <div class="field<?= e($errClass('current_password')) ?>">
                <label for="current_password">Current password <span class="req">*</span></label>
                <div class="input-with-action">
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" placeholder="Enter your current password" required>
                    <button type="button" class="input-action" data-toggle-password="#current_password" aria-label="Show password"><?= icon('eye', 'icon-sm') ?></button>
                </div>
                <?= $errMsg('current_password') ?>
            </div>
            <div class="field<?= e($errClass('new_password')) ?>">
                <label for="new_password">New password <span class="req">*</span></label>
                <div class="input-with-action">
                    <input type="password" id="new_password" name="new_password" autocomplete="new-password" placeholder="At least 8 characters" required>
                    <button type="button" class="input-action" data-toggle-password="#new_password" aria-label="Show password"><?= icon('eye', 'icon-sm') ?></button>
                </div>
                <p class="field-hint">Mix letters and numbers. Avoid passwords you use on other sites.</p>
                <?= $errMsg('new_password') ?>
            </div>
            <div class="field<?= e($errClass('confirm_password')) ?>">
                <label for="confirm_password">Confirm new password <span class="req">*</span></label>
                <div class="input-with-action">
                    <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" placeholder="Re-enter your new password" required>
                    <button type="button" class="input-action" data-toggle-password="#confirm_password" aria-label="Show password"><?= icon('eye', 'icon-sm') ?></button>
                </div>
                <?= $errMsg('confirm_password') ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= icon('lock', 'icon-sm') ?> Update password</button>
            </div>
        </form>
    </div>
</div>
