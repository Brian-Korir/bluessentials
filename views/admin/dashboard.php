<?php
/** @var array $orderStats */
/** @var float $paidRevenue */
/** @var float $orderValue */
/** @var array $productStats */
/** @var array $lowStock */
/** @var int $lowStockCount */
/** @var array $recentOrders */
/** @var array $recentMessages */
/** @var array $topSellers */
/** @var int $threshold */
$totalOrders = (int) $orderStats['total_orders'];
$pendingOrders = (int) $orderStats['pending_orders'];
$deliveredOrders = (int) $orderStats['delivered_orders'];
$unreadMessages = unread_message_count();
?>

<?= render_inline_cues() ?>

<div class="admin-quickbar">
    <div>
        <h2>Here’s what’s happening in your store.</h2>
        <p>Track orders, watch stock levels and jump straight to the things that need attention.</p>
    </div>
    <div class="admin-quickbar-actions">
        <a class="btn btn-outline" href="<?= e(url('/admin/orders')) ?>"><?= icon('orders', 'icon-sm') ?> View orders</a>
        <a class="btn btn-primary" href="<?= e(url('/admin/products/new')) ?>"><?= icon('plus', 'icon-sm') ?> Add product</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card stat-card-featured">
        <div class="stat-card-top">
            <span class="stat-card-icon"><?= icon('cash') ?></span>
            <span class="stat-card-trend">Paid</span>
        </div>
        <span class="stat-card-label">Paid revenue</span>
        <strong class="stat-card-value"><?= e(money($paidRevenue)) ?></strong>
        <span class="stat-card-note">All active orders: <?= e(money($orderValue)) ?></span>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-card-icon stat-icon-blue"><?= icon('orders') ?></span>
        </div>
        <span class="stat-card-label">Total orders</span>
        <strong class="stat-card-value"><?= $totalOrders ?></strong>
        <span class="stat-card-note"><?= $deliveredOrders ?> marked as delivered</span>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-card-icon stat-icon-amber"><?= icon('clock') ?></span>
            <?php if ($pendingOrders > 0): ?><a class="stat-card-link" href="<?= e(url('/admin/orders?status=pending')) ?>">Review <?= icon('arrow-right', 'icon-xs') ?></a><?php endif; ?>
        </div>
        <span class="stat-card-label">Pending orders</span>
        <strong class="stat-card-value"><?= $pendingOrders ?></strong>
        <span class="stat-card-note"><?= $pendingOrders > 0 ? 'Waiting for confirmation' : 'All caught up — nice work' ?></span>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-card-icon stat-icon-red"><?= icon('alert') ?></span>
            <?php if ($lowStockCount > 0): ?><a class="stat-card-link" href="<?= e(url('/admin/products?status=low')) ?>">Restock <?= icon('arrow-right', 'icon-xs') ?></a><?php endif; ?>
        </div>
        <span class="stat-card-label">Low stock items</span>
        <strong class="stat-card-value"><?= $lowStockCount ?></strong>
        <span class="stat-card-note">At or below <?= $threshold ?> units · <?= (int) $productStats['active_products'] ?> active products</span>
    </div>
</div>

<div class="admin-cols">
    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Recent orders</h2>
                    <p>Latest <?= count($recentOrders) ?> order<?= count($recentOrders) === 1 ? '' : 's' ?> from the storefront.</p>
                </div>
                <a class="link-arrow" href="<?= e(url('/admin/orders')) ?>">All orders <?= icon('arrow-right', 'icon-xs') ?></a>
            </div>

            <?php if (empty($recentOrders)): ?>
                <div class="admin-empty">
                    <span class="admin-empty-icon"><?= icon('orders') ?></span>
                    <h3>No orders yet</h3>
                    <p>When a customer checks out, their order will appear here for you to confirm and fulfil.</p>
                    <a class="btn btn-outline btn-sm" href="<?= e(url('/')) ?>" target="_blank" rel="noopener">Open storefront</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Placed</th>
                                <th><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><a class="table-link" href="<?= e(url('/admin/orders/' . (int) $order['id'])) ?>"><?= e($order['order_number']) ?></a></td>
                                    <td>
                                        <div class="table-main"><?= e($order['customer_name']) ?></div>
                                        <div class="table-sub"><?= e($order['customer_phone']) ?></div>
                                    </td>
                                    <td><strong><?= e(money($order['total'])) ?></strong></td>
                                    <td>
                                        <span class="status-badge status-pay-<?= e($order['payment_status']) ?>"><?= e(payment_status_label($order['payment_status'])) ?></span>
                                        <div class="table-sub"><?= e(payment_method_label($order['payment_method'])) ?></div>
                                    </td>
                                    <td><span class="status-badge status-<?= e($order['status']) ?>"><?= e(order_status_label($order['status'])) ?></span></td>
                                    <td>
                                        <div class="table-main"><?= e(format_date($order['created_at'], 'd M Y')) ?></div>
                                        <div class="table-sub"><?= e(format_date($order['created_at'], 'g:i A')) ?></div>
                                    </td>
                                    <td class="table-actions">
                                        <a class="icon-btn icon-btn-sm" href="<?= e(url('/admin/orders/' . (int) $order['id'])) ?>" aria-label="View order <?= e($order['order_number']) ?>" title="View order"><?= icon('chevron-right', 'icon-sm') ?></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Top sellers</h2>
                    <p>Products with the most units sold across non-cancelled orders.</p>
                </div>
            </div>
            <?php if (empty($topSellers)): ?>
                <div class="admin-empty admin-empty-sm">
                    <span class="admin-empty-icon"><?= icon('tag') ?></span>
                    <h3>No sales data yet</h3>
                    <p>Top-selling products will be ranked here after your first orders come in.</p>
                </div>
            <?php else: ?>
                <ol class="top-sellers">
                    <?php foreach ($topSellers as $i => $seller): ?>
                        <li>
                            <span class="top-seller-rank"><?= $i + 1 ?></span>
                            <div class="top-seller-info">
                                <strong><?= e($seller['product_name']) ?></strong>
                                <small>SKU <?= e($seller['product_sku']) ?></small>
                            </div>
                            <div class="top-seller-figures">
                                <strong><?= (int) $seller['units_sold'] ?> unit<?= (int) $seller['units_sold'] === 1 ? '' : 's' ?></strong>
                                <small><?= e(money($seller['sales_value'])) ?></small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-stack">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Contact messages</h2>
                    <p><?= $unreadMessages > 0 ? $unreadMessages . ' unread enquiry' . ($unreadMessages === 1 ? '' : 's') . ' needing a reply.' : 'Latest enquiries from the contact form.' ?></p>
                </div>
                <a class="link-arrow" href="<?= e(url('/admin/messages')) ?>">View inbox <?= icon('arrow-right', 'icon-xs') ?></a>
            </div>
            <?php if (empty($recentMessages)): ?>
                <div class="admin-empty admin-empty-sm">
                    <span class="admin-empty-icon"><?= icon('inbox') ?></span>
                    <h3>No messages yet</h3>
                    <p>Enquiries sent through the storefront contact form will land here.</p>
                </div>
            <?php else: ?>
                <ul class="low-stock-list">
                    <?php foreach ($recentMessages as $msg): ?>
                        <?php $isUnread = (int) $msg['is_read'] === 0; $initial = strtoupper(substr(trim((string) $msg['name']), 0, 1)); ?>
                        <li>
                            <span class="msg-avatar<?= $isUnread ? ' is-unread' : '' ?>" aria-hidden="true"><?= e($initial !== '' ? $initial : '?') ?></span>
                            <div class="low-stock-info">
                                <strong><?= e($msg['subject'] !== '' ? $msg['subject'] : 'General enquiry') ?></strong>
                                <small><?= e($msg['name']) ?> · <?= e(format_date($msg['created_at'], 'd M Y')) ?></small>
                            </div>
                            <?php if ($isUnread): ?><span class="status-badge msg-badge-unread">New</span><?php endif; ?>
                            <a class="icon-btn icon-btn-sm" href="<?= e(url('/admin/messages/' . (int) $msg['id'])) ?>" aria-label="Read message from <?= e($msg['name']) ?>" title="Read message"><?= icon('eye', 'icon-sm') ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Low stock alert</h2>
                    <p>Active products at or below <?= $threshold ?> units.</p>
                </div>
                <a class="link-arrow" href="<?= e(url('/admin/products?status=low')) ?>">All <?= icon('arrow-right', 'icon-xs') ?></a>
            </div>
            <?php if (empty($lowStock)): ?>
                <div class="admin-empty admin-empty-sm">
                    <span class="admin-empty-icon admin-empty-icon-green"><?= icon('check-circle') ?></span>
                    <h3>Stock levels look healthy</h3>
                    <p>No active products are below your low-stock threshold of <?= $threshold ?> units.</p>
                </div>
            <?php else: ?>
                <ul class="low-stock-list">
                    <?php foreach ($lowStock as $item): ?>
                        <?php $state = product_stock_state((int) $item['stock'], $threshold); ?>
                        <li>
                            <img src="<?= e(product_image($item['image'])) ?>" alt="" width="48" height="48" loading="lazy">
                            <div class="low-stock-info">
                                <strong><?= e($item['name']) ?></strong>
                                <small><?= e($item['category_name']) ?> · <?= e($item['sku']) ?></small>
                            </div>
                            <span class="status-badge stock-badge-<?= e($state['key']) ?>"><?= (int) $item['stock'] ?> left</span>
                            <a class="icon-btn icon-btn-sm" href="<?= e(url('/admin/products/' . (int) $item['id'] . '/edit')) ?>" aria-label="Edit <?= e($item['name']) ?>" title="Edit product"><?= icon('edit', 'icon-sm') ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="panel panel-tips">
            <div class="panel-head">
                <div>
                    <h2>Store checklist</h2>
                    <p>Quick housekeeping for a smooth storefront.</p>
                </div>
            </div>
            <ul class="checklist">
                <li class="is-done"><?= icon('check-circle', 'icon-sm') ?><div><strong>Store details set</strong><span>Contact info and currency are live.</span></div></li>
                <li class="is-done"><?= icon('check-circle', 'icon-sm') ?><div><strong>Delivery rules active</strong><span>Flat fee and free-delivery threshold applied at checkout.</span></div></li>
                <li class="is-done"><?= icon('check-circle', 'icon-sm') ?><div><strong>Bank details on file</strong><span>Shown to customers who choose bank transfer.</span></div></li>
                <li><?= icon('info', 'icon-sm') ?><div><strong>Review products before launch</strong><span>Replace demo images and copy with your real catalogue.</span></div></li>
            </ul>
            <a class="btn btn-outline btn-sm btn-block" href="<?= e(url('/admin/settings')) ?>"><?= icon('settings', 'icon-sm') ?> Open store settings</a>
        </div>
    </div>
</div>
