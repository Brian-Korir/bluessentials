<?php
/** @var array $orders */
/** @var array $statuses */
/** @var array $counts */
/** @var array $filters */
/** @var int $total */
/** @var int $page */
/** @var int $totalPages */
/** @var array $queryParams */
$buildQuery = function (array $overrides = []) use ($queryParams) {
    $params = array_merge($queryParams, $overrides);
    foreach ($params as $key => $value) {
        if ($value === '' || $value === null || $value === false || $value === 0) {
            unset($params[$key]);
        }
    }
    return '/admin/orders' . (empty($params) ? '' : '?' . http_build_query($params));
};
$hasFilters = ($filters['status'] !== '' || $filters['q'] !== '');
?>

<div class="admin-page-head">
    <p class="admin-page-count"><strong><?= (int) $total ?></strong> order<?= $total === 1 ? '' : 's' ?><?= $hasFilters ? ' match your filters' : ' in total' ?>.</p>
    <?php if ($hasFilters): ?>
        <a class="btn btn-ghost btn-sm" href="<?= e(url('/admin/orders')) ?>"><?= icon('close', 'icon-sm') ?> Clear filters</a>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="order-tabs">
        <a class="order-tab<?= $filters['status'] === '' ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['status' => '', 'page' => 1]))) ?>">
            All orders <span><?= (int) $counts['all'] ?></span>
        </a>
        <?php foreach ($statuses as $status): ?>
            <a class="order-tab<?= $filters['status'] === $status ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['status' => $status, 'page' => 1]))) ?>">
                <?= e(order_status_label($status)) ?> <span><?= (int) ($counts[$status] ?? 0) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <form class="admin-filters admin-filters-orders" method="get" action="<?= e(url('/admin/orders')) ?>">
        <?php if ($filters['status'] !== ''): ?><input type="hidden" name="status" value="<?= e($filters['status']) ?>"><?php endif; ?>
        <div class="admin-filter-field admin-filter-search">
            <label class="sr-only" for="orderSearch">Search orders</label>
            <?= icon('search', 'icon-sm') ?>
            <input id="orderSearch" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search order number, customer, phone or email…">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm"><?= icon('search', 'icon-sm') ?> Search</button>
        <?php if ($filters['q'] !== ''): ?>
            <a class="btn btn-ghost btn-sm" href="<?= e(url($buildQuery(['q' => '', 'page' => 1]))) ?>">Reset search</a>
        <?php endif; ?>
    </form>

    <?php if (empty($orders)): ?>
        <div class="admin-empty">
            <span class="admin-empty-icon"><?= icon('orders') ?></span>
            <h3>No orders found</h3>
            <p><?= $hasFilters ? 'Try a different status or search term.' : 'New orders from the storefront will land here as soon as customers check out.' ?></p>
            <?php if ($hasFilters): ?><a class="btn btn-outline btn-sm" href="<?= e(url('/admin/orders')) ?>">View all orders</a><?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table admin-table-orders">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Order status</th>
                        <th>Placed</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php $orderUrl = url('/admin/orders/' . (int) $order['id']); ?>
                        <tr>
                            <td><a class="table-link" href="<?= e($orderUrl) ?>"><?= e($order['order_number']) ?></a></td>
                            <td>
                                <div class="table-main"><?= e($order['customer_name']) ?></div>
                                <div class="table-sub"><?= e($order['customer_phone']) ?> · <?= e($order['city']) ?></div>
                            </td>
                            <td><?= (int) $order['item_count'] ?> item<?= (int) $order['item_count'] === 1 ? '' : 's' ?></td>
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
                                <a class="btn btn-outline btn-xs" href="<?= e($orderUrl) ?>">View order</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="admin-pagination">
                <span>Page <?= (int) $page ?> of <?= (int) $totalPages ?></span>
                <div class="admin-pagination-links">
                    <?php if ($page > 1): ?>
                        <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page - 1]))) ?>" aria-label="Previous page"><?= icon('chevron-left', 'icon-sm') ?></a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a class="page-btn<?= $i === $page ? ' is-active' : '' ?>" href="<?= e(url($buildQuery(['page' => $i]))) ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a class="page-btn page-nav" href="<?= e(url($buildQuery(['page' => $page + 1]))) ?>" aria-label="Next page"><?= icon('chevron-right', 'icon-sm') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
