<?php

class CheckoutController
{
    public function index(): void
    {
        $lines = Cart::detailed();
        if (empty($lines)) {
            flash('info', 'Your cart is empty. Add a few items before checking out.');
            redirect('/shop');
        }

        $old = [
            'customer_name' => '',
            'customer_email' => '',
            'customer_phone' => '',
            'delivery_address' => '',
            'city' => '',
            'notes' => '',
            'payment_method' => 'cod',
        ];

        $this->renderCheckout($lines, $old, []);
    }

    public function placeOrder(): void
    {
        $lines = Cart::detailed();
        if (empty($lines)) {
            flash('error', 'Your cart is empty. Add a few items before checking out.');
            redirect('/shop');
        }

        $old = [
            'customer_name' => trim((string) ($_POST['customer_name'] ?? '')),
            'customer_email' => trim((string) ($_POST['customer_email'] ?? '')),
            'customer_phone' => trim((string) ($_POST['customer_phone'] ?? '')),
            'delivery_address' => trim((string) ($_POST['delivery_address'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
            'payment_method' => trim((string) ($_POST['payment_method'] ?? 'cod')),
        ];

        $errors = [];
        if (mb_strlen($old['customer_name']) < 2) {
            $errors['customer_name'] = 'Please enter your full name.';
        } elseif (mb_strlen($old['customer_name']) > 150) {
            $errors['customer_name'] = 'Name must be 150 characters or fewer.';
        }

        if (!filter_var($old['customer_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = 'Enter a valid email address, for example name@example.com.';
        }

        $digits = preg_replace('/\D/', '', $old['customer_phone']);
        if ($old['customer_phone'] === '' || !preg_match('/^\+?[0-9][0-9\s\-()]{6,19}$/', $old['customer_phone']) || strlen((string) $digits) < 7) {
            $errors['customer_phone'] = 'Enter a valid phone number, e.g. 0712 345 678.';
        }

        if (mb_strlen($old['delivery_address']) < 5) {
            $errors['delivery_address'] = 'Please enter a delivery address, including building or street.';
        } elseif (mb_strlen($old['delivery_address']) > 255) {
            $errors['delivery_address'] = 'Address must be 255 characters or fewer.';
        }

        if (mb_strlen($old['city']) < 2) {
            $errors['city'] = 'Please enter your town or city.';
        } elseif (mb_strlen($old['city']) > 100) {
            $errors['city'] = 'Town or city must be 100 characters or fewer.';
        }

        if (!in_array($old['payment_method'], ['cod', 'bank_transfer'], true)) {
            $errors['payment_method'] = 'Please choose a payment method.';
        }

        if (mb_strlen($old['notes']) > 1000) {
            $errors['notes'] = 'Order notes must be 1,000 characters or fewer.';
        }

        if (!empty($errors)) {
            http_response_code(422);
            $this->renderCheckout($lines, $old, $errors);
            return;
        }

        $pdo = db();

        try {
            $pdo->beginTransaction();

            $rawCart = Cart::raw();
            $lockedLines = [];

            foreach ($rawCart as $productId => $quantity) {
                $quantity = (int) $quantity;
                if ($quantity < 1) {
                    continue;
                }

                $stmt = $pdo->prepare(
                    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                     FROM products p
                     INNER JOIN categories c ON c.id = p.category_id
                     WHERE p.id = ? AND p.is_active = 1
                     FOR UPDATE"
                );
                $stmt->execute([(int) $productId]);
                $product = $stmt->fetch();

                if (!$product) {
                    throw new DomainException('One of the items in your cart is no longer available. Please review your cart and try again.');
                }
                if ((int) $product['stock'] < $quantity) {
                    throw new DomainException(
                        'Only ' . (int) $product['stock'] . ' unit(s) of ' . $product['name'] . ' remain in stock. Please update your cart before checking out.'
                    );
                }

                $lockedLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => (float) $product['price'] * $quantity,
                ];
            }

            if (empty($lockedLines)) {
                throw new DomainException('Your cart is empty. Add a few items before checking out.');
            }

            $totals = Cart::totals($lockedLines);
            $orderNumber = $this->generateOrderNumber($pdo);

            $insertOrder = $pdo->prepare(
                "INSERT INTO orders
                    (order_number, customer_name, customer_email, customer_phone, delivery_address, city, notes,
                     payment_method, payment_status, status, subtotal, shipping, total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'unpaid', 'pending', ?, ?, ?)"
            );
            $insertOrder->execute([
                $orderNumber,
                $old['customer_name'],
                strtolower($old['customer_email']),
                $old['customer_phone'],
                $old['delivery_address'],
                $old['city'],
                $old['notes'] !== '' ? $old['notes'] : null,
                $old['payment_method'],
                $totals['subtotal'],
                $totals['shipping'],
                $totals['total'],
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $insertItem = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, product_sku, unit_price, quantity, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $decrementStock = $pdo->prepare('UPDATE products SET stock = stock - ?, units_sold = units_sold + ? WHERE id = ? AND stock >= ?');

            foreach ($lockedLines as $line) {
                $product = $line['product'];
                $quantity = (int) $line['quantity'];

                $insertItem->execute([
                    $orderId,
                    (int) $product['id'],
                    $product['name'],
                    $product['sku'],
                    $product['price'],
                    $quantity,
                    $line['line_total'],
                ]);

                $decrementStock->execute([$quantity, $quantity, (int) $product['id'], $quantity]);
                if ($decrementStock->rowCount() !== 1) {
                    throw new DomainException('Stock changed while placing your order. Please review your cart and try again.');
                }
            }

            $pdo->commit();
        } catch (DomainException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', $e->getMessage());
            redirect('/cart');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        Cart::clear();
        unset($_SESSION['_cart_undo']);
        if (!isset($_SESSION['my_orders']) || !is_array($_SESSION['my_orders'])) {
            $_SESSION['my_orders'] = [];
        }
        $_SESSION['my_orders'][] = $orderNumber;

        redirect('/order/' . rawurlencode($orderNumber));
    }

    public function showOrder(string $orderNumber): void
    {
        $myOrders = $_SESSION['my_orders'] ?? [];
        if (!is_array($myOrders) || !in_array($orderNumber, $myOrders, true)) {
            abort(404, 'We could not find that order in this session. If you just placed an order, please contact us with your order number and we will help.');
        }

        $stmt = db()->prepare('SELECT * FROM orders WHERE order_number = ? LIMIT 1');
        $stmt->execute([$orderNumber]);
        $order = $stmt->fetch();
        if (!$order) {
            abort(404, 'That order could not be found.');
        }

        $itemsStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
        $itemsStmt->execute([(int) $order['id']]);

        render('storefront/order-success', [
            'pageTitle' => 'Order ' . $order['order_number'] . ' confirmed',
            'metaDescription' => 'Thank you for your order from ' . setting('store_name') . '.',
            'bodyClass' => 'page-order-success',
            'noindex' => true,
            'order' => $order,
            'items' => $itemsStmt->fetchAll(),
        ]);
    }

    private function renderCheckout(array $lines, array $old, array $errors): void
    {
        $totals = Cart::totals($lines);
        $hasStockIssue = false;
        foreach ($lines as $line) {
            if (empty($line['in_stock'])) {
                $hasStockIssue = true;
                break;
            }
        }

        render('storefront/checkout', [
            'pageTitle' => 'Checkout',
            'metaDescription' => 'Complete your ' . setting('store_name') . ' order.',
            'bodyClass' => 'page-checkout',
            'lines' => $lines,
            'totals' => $totals,
            'old' => $old,
            'errors' => $errors,
            'hasStockIssue' => $hasStockIssue,
        ]);
    }

    private function generateOrderNumber(PDO $pdo): string
    {
        $check = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE order_number = ?');
        for ($i = 0; $i < 12; $i++) {
            $candidate = 'BE-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $check->execute([$candidate]);
            if ((int) $check->fetchColumn() === 0) {
                return $candidate;
            }
        }
        return 'BE-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
