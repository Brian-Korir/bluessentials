<?php
/** @var array $order */
/** @var array $items */
/** @var array $statuses */
/** @var array $paymentStatuses */
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $order['customer_phone']);
$itemCount = 0;
foreach ($items as $item) {
    $itemCount += (int) $item['quantity'];
}
?>

<div class="admin-page-head">
    <a class="link-arrow link-arrow-back" href="<?= e(url('/admin/orders')) ?>"><?= icon('chevron-left', 'icon-sm') ?> Back to orders</a>
</div>

<div class="order-detail-head">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Order details</span>
        <h2><?= e($order['order_number']) ?></h2>
        <p>Placed <?= e(format_date($order['created_at'], 'd M Y \a\t g:i A')) ?> · <?= $itemCount ?> item<?= $itemCount === 1 ? '' : 's' ?></p>
    </div>
    <div class="order-detail-badges">
        <span class="status-badge status-<?= e($order['status']) ?>"><?= e(order_status_label($order['status'])) ?></span>
        <span class="status-badge status-pay-<?= e($order['payment_status']) ?>"><?= e(payment_status_label($order['payment_status'])) ?></span>
    </div>
</div>

<?php foreach (take_flashes('milestone') as $milestone): ?>
    <div class="confirmation-state admin-confirmation" role="status">
        <span class="confirmation-icon" aria-hidden="true"><?= icon('check') ?></span>
        <div class="confirmation-body">
            <span class="eyebrow"><span class="eyebrow-dot"></span> Order updated</span>
            <h3><?= e((string) $milestone['message']) ?></h3>
            <p>Order status is now <strong><?= e(order_status_label($order['status'])) ?></strong> and payment is marked <strong><?= e(payment_status_label($order['payment_status'])) ?></strong>. The customer-facing record reflects this immediately.</p>
        </div>
    </div>
<?php endforeach; ?>

<div class="order-detail-grid">
    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Items ordered</h2>
                    <p>What the customer will receive.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="admin-table order-items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Unit price</th>
                            <th>Qty</th>
                            <th>Line total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="table-main"><?= e($item['product_name']) ?></div>
                                    <div class="table-sub">SKU <?= e($item['product_sku']) ?></div>
                                </td>
                                <td><?= e(money($item['unit_price'])) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td><strong><?= e(money($item['line_total'])) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <dl class="summary-rows order-totals">
                <div><dt>Subtotal</dt><dd><?= e(money($order['subtotal'])) ?></dd></div>
                <div><dt>Delivery</dt><dd><?= (float) $order['shipping'] <= 0 ? '<span class="text-success">Free</span>' : e(money($order['shipping'])) ?></dd></div>
                <div class="summary-total"><dt>Order total</dt><dd><?= e(money($order['total'])) ?></dd></div>
            </dl>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Customer &amp; delivery</h2>
                    <p>Contact details and where the order should go.</p>
                </div>
            </div>
            <div class="order-info-grid">
                <div class="order-info-item">
                    <span>Customer name</span>
                    <strong><?= e($order['customer_name']) ?></strong>
                </div>
                <div class="order-info-item">
                    <span>Phone number</span>
                    <strong><a href="<?= e($telHref) ?>"><?= e($order['customer_phone']) ?></a></strong>
                </div>
                <div class="order-info-item">
                    <span>Email address</span>
                    <strong><a href="mailto:<?= e($order['customer_email']) ?>"><?= e($order['customer_email']) ?></a></strong>
                </div>
                <div class="order-info-item">
                    <span>Town / city</span>
                    <strong><?= e($order['city']) ?></strong>
                </div>
                <div class="order-info-item order-info-full">
                    <span>Delivery address</span>
                    <strong><?= e($order['delivery_address']) ?></strong>
                </div>
                <div class="order-info-item order-info-full">
                    <span>Customer notes</span>
                    <?php if (!empty($order['notes'])): ?>
                        <strong class="order-notes"><?= nl2br(e($order['notes'])) ?></strong>
                    <?php else: ?>
                        <strong class="text-muted">No notes provided.</strong>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Update order</h2>
                    <p>Keep the status and payment record accurate.</p>
                </div>
            </div>
            <form method="post" action="<?= e(url('/admin/orders/' . (int) $order['id'])) ?>" class="admin-form">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="orderStatus">Order status</label>
                    <select id="orderStatus" name="status">
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e(order_status_label($status)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="paymentStatus">Payment status</label>
                    <select id="paymentStatus" name="payment_status">
                        <?php foreach ($paymentStatuses as $status): ?>
                            <option value="<?= e($status) ?>" <?= $order['payment_status'] === $status ? 'selected' : '' ?>><?= e(payment_status_label($status)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-hint">Payment method chosen by customer: <strong><?= e(payment_method_label($order['payment_method'])) ?></strong>.</p>
                </div>
                <div class="field">
                    <label for="adminNote">Internal note <span class="optional">(optional)</span></label>
                    <textarea id="adminNote" name="admin_note" rows="4" maxlength="2000" placeholder="e.g. Confirmed by phone, delivery booked for Friday morning."><?= e((string) $order['admin_note']) ?></textarea>
                    <p class="field-hint">Only visible to staff — customers never see this.</p>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><?= icon('check', 'icon-sm') ?> Save order update</button>
            </form>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Payment summary</h2>
                </div>
            </div>
            <ul class="order-side-list">
                <li><span>Method</span><strong><?= e(payment_method_label($order['payment_method'])) ?></strong></li>
                <li><span>Payment status</span><span class="status-badge status-pay-<?= e($order['payment_status']) ?>"><?= e(payment_status_label($order['payment_status'])) ?></span></li>
                <li><span>Order total</span><strong class="order-side-total"><?= e(money($order['total'])) ?></strong></li>
                <li><span>Placed on</span><strong><?= e(format_date($order['created_at'], 'd M Y, g:i A')) ?></strong></li>
                <li><span>Last updated</span><strong><?= e(format_date($order['updated_at'], 'd M Y, g:i A')) ?></strong></li>
            </ul>
            <?php if ($order['payment_method'] === 'bank_transfer' && $order['payment_status'] === 'unpaid'): ?>
                <div class="inline-alert inline-alert-info">
                    <?= icon('info', 'icon-sm') ?>
                    <p>Bank transfer order. Mark as <strong>Paid</strong> once the funds have cleared and the slip has been checked.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
