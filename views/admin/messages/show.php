<?php
/** @var array $message */
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $message['phone']);
$replySubject = rawurlencode('Re: ' . $message['subject']);
$initial = strtoupper(mb_substr(trim((string) $message['name']), 0, 1));
?>

<div class="admin-page-head">
    <a class="link-arrow link-arrow-back" href="<?= e(url('/admin/messages')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Back to messages</a>
</div>

<div class="order-detail-head">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Contact form message</span>
        <h2><?= e($message['subject']) ?></h2>
        <p>Received <?= e(format_date($message['created_at'], 'd M Y \a\t g:i A')) ?> from <?= e($message['name']) ?></p>
    </div>
    <div class="order-detail-badges">
        <?php if ((int) $message['is_read'] === 0): ?>
            <span class="status-badge msg-badge-unread">Unread</span>
        <?php else: ?>
            <span class="status-badge status-hidden">Read</span>
        <?php endif; ?>
    </div>
</div>

<div class="order-detail-grid">
    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Message</h2>
                    <p>Sent via the contact form on <?= e(url('/contact')) ?>.</p>
                </div>
            </div>
            <div class="msg-body">
                <?= nl2br(e((string) $message['message'])) ?>
            </div>
        </div>
    </div>

    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Sender details</h2>
                    <p>Follow up directly using the details below.</p>
                </div>
            </div>
            <div class="order-info-grid">
                <div class="order-info-item order-info-full">
                    <span>Name</span>
                    <strong><?= e($message['name']) ?></strong>
                </div>
                <div class="order-info-item order-info-full">
                    <span>Email address</span>
                    <strong><a href="mailto:<?= e($message['email']) ?>?subject=<?= e($replySubject) ?>"><?= e($message['email']) ?></a></strong>
                </div>
                <div class="order-info-item order-info-full">
                    <span>Phone number</span>
                    <?php if (!empty($message['phone'])): ?>
                        <strong><a href="<?= e($telHref) ?>"><?= e($message['phone']) ?></a></strong>
                    <?php else: ?>
                        <strong class="text-muted">Not provided</strong>
                    <?php endif; ?>
                </div>
            </div>
            <div class="msg-actions">
                <a class="btn btn-primary btn-block" href="mailto:<?= e($message['email']) ?>?subject=<?= e($replySubject) ?>"><?= icon('mail', 'icon-sm') ?> Reply by email</a>
                <?php if (!empty($message['phone'])): ?>
                    <a class="btn btn-outline btn-block" href="<?= e($telHref) ?>"><?= icon('phone', 'icon-sm') ?> Call <?= e($message['name']) ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Manage message</h2>
                </div>
            </div>
            <div class="msg-manage">
                <form method="post" action="<?= e(url('/admin/messages/' . (int) $message['id'] . '/read')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-block">
                        <?= icon((int) $message['is_read'] === 1 ? 'mail' : 'check', 'icon-sm') ?>
                        <?= (int) $message['is_read'] === 1 ? 'Mark as unread' : 'Mark as read' ?>
                    </button>
                </form>
                <form method="post" action="<?= e(url('/admin/messages/' . (int) $message['id'] . '/delete')) ?>" data-confirm="Delete the message from “<?= e($message['name']) ?>”? This cannot be undone.">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-outline-danger btn-block"><?= icon('trash', 'icon-sm') ?> Delete message</button>
                </form>
            </div>
        </div>
    </div>
</div>
