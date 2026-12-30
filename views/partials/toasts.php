<?php
/** @var array $toasts */
/** @var string $toastStackClass */
$toastStackClass = $toastStackClass ?? '';
if (empty($toasts)) {
    return;
}
?>
<div class="toast-stack<?= $toastStackClass !== '' ? ' ' . e($toastStackClass) : '' ?>" id="toastStack" aria-live="polite" aria-atomic="false">
    <?php foreach ($toasts as $toast): ?>
        <?php
        $toastType = in_array(($toast['type'] ?? ''), ['success', 'error', 'info'], true) ? $toast['type'] : 'info';
        $action = isset($toast['action']) && is_array($toast['action']) ? $toast['action'] : null;
        $timeout = $action ? 10000 : ($toastType === 'error' ? 9000 : 6500);
        $iconName = $toastType === 'success' ? 'check-circle' : ($toastType === 'error' ? 'alert' : 'info');
        ?>
        <div class="toast toast-<?= e($toastType) ?><?= $action ? ' toast-has-action' : '' ?>" role="<?= $toastType === 'error' ? 'alert' : 'status' ?>" data-toast data-toast-timeout="<?= (int) $timeout ?>">
            <span class="toast-icon"><?= icon($iconName) ?></span>
            <div class="toast-body">
                <p><?= e((string) ($toast['message'] ?? '')) ?></p>
                <?php if ($action): ?>
                    <?php if (($action['method'] ?? 'get') === 'post'): ?>
                        <form class="toast-action-form" method="post" action="<?= e((string) $action['url']) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="toast-action"><?= e((string) $action['label']) ?> <?= icon('arrow-right', 'icon-xs') ?></button>
                        </form>
                    <?php else: ?>
                        <a class="toast-action" href="<?= e((string) $action['url']) ?>"<?= !empty($action['target']) ? ' target="' . e((string) $action['target']) . '" rel="noopener"' : '' ?>><?= e((string) $action['label']) ?> <?= icon('arrow-right', 'icon-xs') ?></a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <button type="button" class="toast-close" data-toast-close aria-label="Dismiss notification"><?= icon('close') ?></button>
        </div>
    <?php endforeach; ?>
</div>
