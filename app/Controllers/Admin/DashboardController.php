<?php

class AdminDashboardController
{
    public function index(): void
    {
        require_admin();
        $pdo = db();

        $threshold = (int) setting('low_stock_threshold', 10);

        $orderStats = $pdo->query(
            "SELECT
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END), 0) AS pending_orders,
                COALESCE(SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END), 0) AS delivered_orders
             FROM orders"
        )->fetch();

        $paidRevenue = (float) $pdo->query(
            "SELECT COALESCE(SUM(total), 0) FROM orders WHERE payment_status = 'paid' AND status <> 'cancelled'"
        )->fetchColumn();

        $orderValue = (float) $pdo->query(
            "SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'"
        )->fetchColumn();

        $productStats = $pdo->query(
            "SELECT
                COUNT(*) AS total_products,
                COALESCE(SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END), 0) AS active_products
             FROM products"
        )->fetch();

        $lowStockStmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1 AND p.stock <= ?
             ORDER BY p.stock ASC, p.name ASC
             LIMIT 6"
        );
        $lowStockStmt->execute([$threshold]);
        $lowStock = $lowStockStmt->fetchAll();

        $lowStockCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM products WHERE is_active = 1 AND stock <= " . $threshold
        )->fetchColumn();

        $recentOrders = $pdo->query(
            "SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT 6"
        )->fetchAll();

        $recentMessages = [];
        try {
            $recentMessages = $pdo->query(
                "SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC, id DESC LIMIT 4"
            )->fetchAll();
        } catch (Throwable $e) {
            $recentMessages = [];
        }

        $topSellers = $pdo->query(
            "SELECT oi.product_name, oi.product_sku, SUM(oi.quantity) AS units_sold, SUM(oi.line_total) AS sales_value
             FROM order_items oi
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.status <> 'cancelled'
             GROUP BY oi.product_name, oi.product_sku
             ORDER BY units_sold DESC
             LIMIT 5"
        )->fetchAll();

        render('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'adminSection' => 'dashboard',
            'orderStats' => $orderStats,
            'paidRevenue' => $paidRevenue,
            'orderValue' => $orderValue,
            'productStats' => $productStats,
            'lowStock' => $lowStock,
            'lowStockCount' => $lowStockCount,
            'recentOrders' => $recentOrders,
            'recentMessages' => $recentMessages,
            'topSellers' => $topSellers,
            'threshold' => $threshold,
        ], 'admin');
    }
}
