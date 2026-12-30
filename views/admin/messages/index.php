<?php
/** @var array $messages */
/** @var int $unreadCount */
$total = count($messages);
?>

<?= render_inline_cues() ?>

<div class="admin-page-head">
    <p class="admin-page-count">
        <strong><?= (int) $unreadCount ?></strong> unread of <strong><?= (int) $total ?></strong> message<?= $total === 1 ? '' : 's' ?> from the storefront contact form.
    </p>
</div>

<div class="panel">
    <?php if ($total === 0): ?>
        <div class="admin-empty">
            <span class="admin-empty-icon"><?= icon('inbox') ?></span>
            <h3>No messages yet</h3>
            <p>When a customer sends the contact form on the storefront, their message lands here for your team to follow up.</p>
            <a class="btn btn-outline btn-sm" href="<?= e(url('/contact')) ?>" target="_blank" rel="noopener"><?= icon('external', 'icon-sm') ?> View contact page</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table admin-table-messages">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Subject &amp; message</th>
                        <th>Received</th>
                        <th>Status</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <?php
                        $isUnread = (int) $msg['is_read'] === 0;
                        $viewUrl = url('/admin/messages/' . (int) $msg['id']);
                        $preview = trim(preg_replace('/\s+/', ' ', (string) $msg['message']));
                        if (mb_strlen($preview) > 110) {
                            $preview = mb_substr($preview, 0, 110) . '…';
                        }
                        $initial = strtoupper(mb_substr(trim((string) $msg['name']), 0, 1));
                        ?>
                        <tr class="<?= $isUnread ? 'msg-row-unread' : '' ?>">
                            <td>
                                <div class="table-product">
                                    <span class="msg-avatar<?= $isUnread ? ' is-unread' : '' ?>" aria-hidden="true"><?= e($initial !== '' ? $initial : '?') ?></span>
                                    <div>
                                        <a class="table-main table-link" href="<?= e($viewUrl) ?>"><?= e($msg['name']) ?></a>
                                        <div class="table-sub"><?= e($msg['email']) ?></div>
                                        <?php if (!empty($msg['phone'])): ?>
                                            <div class="table-sub"><?= e($msg['phone']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a class="table-main table-link msg-subject" href="<?= e($viewUrl) ?>"><?= e($msg['subject']) ?></a>
                                <div class="table-sub msg-preview"><?= e($preview) ?></div>
                            </td>
                            <td>
                                <div class="table-main"><?= e(format_date($msg['created_at'], 'd M Y')) ?></div>
                                <div class="table-sub"><?= e(format_date($msg['created_at'], 'g:i A')) ?></div>
                            </td>
                            <td>
                                <?php if ($isUnread): ?>
                                    <span class="status-badge msg-badge-unread">Unread</span>
                                <?php else: ?>
                                    <span class="status-badge status-hidden">Read</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-actions">
                                <a class="icon-btn icon-btn-sm" href="<?= e($viewUrl) ?>" aria-label="Open message from <?= e($msg['name']) ?>" title="Open message"><?= icon('eye', 'icon-sm') ?></a>
                                <form method="post" action="<?= e(url('/admin/messages/' . (int) $msg['id'] . '/read')) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-btn icon-btn-sm" aria-label="Mark as <?= $isUnread ? 'read' : 'unread' ?>" title="Mark as <?= $isUnread ? 'read' : 'unread' ?>">
                                        <?= icon($isUnread ? 'check' : 'mail', 'icon-sm') ?>
                                    </button>
                                </form>
                                <form method="post" action="<?= e(url('/admin/messages/' . (int) $msg['id'] . '/delete')) ?>" data-confirm="Delete the message from “<?= e($msg['name']) ?>”? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-btn icon-btn-sm icon-btn-danger" aria-label="Delete message from <?= e($msg['name']) ?>" title="Delete message"><?= icon('trash', 'icon-sm') ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
