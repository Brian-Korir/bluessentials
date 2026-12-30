<?php

class AdminOrderController
{
    private const STATUSES = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    private const PAYMENT_STATUSES = ['unpaid', 'paid', 'refunded'];

    public function index(): void
    {
        require_admin();
        $pdo = db();

        $status = trim((string) ($_GET['status'] ?? ''));
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 12;

        $where = ['1 = 1'];
        $params = [];

        if ($status !== '' && in_array($status, self::STATUSES, true)) {
            $where[] = 'o.status = ?';
            $params[] = $status;
        } else {
            $status = '';
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = '(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ? OR o.customer_email LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o WHERE $whereSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             WHERE $whereSql
             ORDER BY o.created_at DESC, o.id DESC
             LIMIT $perPage OFFSET $offset"
        );
        $stmt->execute($params);
        $orders = $stmt->fetchAll();

        $counts = ['all' => 0];
        foreach (self::STATUSES as $s) {
            $counts[$s] = 0;
        }
        foreach ($pdo->query('SELECT status, COUNT(*) AS total FROM orders GROUP BY status')->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
            $counts['all'] += (int) $row['total'];
        }

        $queryParams = [];
        if ($status !== '') {
            $queryParams['status'] = $status;
        }
        if ($q !== '') {
            $queryParams['q'] = $q;
        }

        render('admin/orders/index', [
            'pageTitle' => 'Orders',
            'adminSection' => 'orders',
            'orders' => $orders,
            'statuses' => self::STATUSES,
            'counts' => $counts,
            'filters' => ['status' => $status, 'q' => $q],
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'queryParams' => $queryParams,
        ], 'admin');
    }

    public function show(string $id): void
    {
        require_admin();
        $order = $this->findOrFail((int) $id);

        $itemsStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
        $itemsStmt->execute([(int) $order['id']]);

        render('admin/orders/show', [
            'pageTitle' => 'Order ' . $order['order_number'],
            'adminSection' => 'orders',
            'order' => $order,
            'items' => $itemsStmt->fetchAll(),
            'statuses' => self::STATUSES,
            'paymentStatuses' => self::PAYMENT_STATUSES,
        ], 'admin');
    }

    public function update(string $id): void
    {
        require_admin();
        $order = $this->findOrFail((int) $id);

        $status = (string) ($_POST['status'] ?? '');
        $paymentStatus = (string) ($_POST['payment_status'] ?? '');
        $adminNote = trim((string) ($_POST['admin_note'] ?? ''));

        if (!in_array($status, self::STATUSES, true)) {
            flash('error', 'Please choose a valid order status.');
            redirect('/admin/orders/' . (int) $order['id']);
        }
        if (!in_array($paymentStatus, self::PAYMENT_STATUSES, true)) {
            flash('error', 'Please choose a valid payment status.');
            redirect('/admin/orders/' . (int) $order['id']);
        }
        if (mb_strlen($adminNote) > 2000) {
            flash('error', 'Internal note must be 2,000 characters or fewer.');
            redirect('/admin/orders/' . (int) $order['id']);
        }

        $stmt = db()->prepare('UPDATE orders SET status = ?, payment_status = ?, admin_note = ? WHERE id = ?');
        $stmt->execute([$status, $paymentStatus, $adminNote !== '' ? $adminNote : null, (int) $order['id']]);

        flash('success', 'Order ' . $order['order_number'] . ' was updated.', 'milestone');
        redirect('/admin/orders/' . (int) $order['id']);
    }

    private function findOrFail(int $id): array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) {
            abort(404, 'That order could not be found.');
        }
        return $order;
    }
}
