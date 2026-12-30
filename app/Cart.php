<?php

/**
 * Session-backed shopping cart. Prices, stock and product details are always
 * read fresh from the database; only product IDs and quantities live in session.
 */
final class Cart
{
    private const MAX_QTY = 99;

    public static function raw(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    private static function save(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    /**
     * @return array{ok:bool, message:string}
     */
    public static function add(int $productId, int $quantity): array
    {
        $quantity = max(1, min(self::MAX_QTY, $quantity));

        $stmt = db()->prepare('SELECT id, name, stock, is_active FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product || (int) $product['is_active'] !== 1) {
            return ['ok' => false, 'message' => 'That product is no longer available.'];
        }

        $stock = (int) $product['stock'];
        if ($stock <= 0) {
            return ['ok' => false, 'message' => 'Sorry, ' . $product['name'] . ' is out of stock.'];
        }

        $cart = self::raw();
        $current = isset($cart[$productId]) ? (int) $cart[$productId] : 0;
        $requested = $current + $quantity;

        if ($requested > $stock) {
            $cart[$productId] = $stock;
            self::save($cart);
            return [
                'ok' => false,
                'message' => 'Only ' . $stock . ' unit(s) of ' . $product['name'] . ' available. Your cart has been updated to the maximum in stock.',
            ];
        }

        $cart[$productId] = $requested;
        self::save($cart);
        return ['ok' => true, 'message' => $product['name'] . ' was added to your cart.'];
    }

    public static function update(int $productId, int $quantity): void
    {
        $cart = self::raw();
        if (!isset($cart[$productId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
            self::save($cart);
            return;
        }

        $stmt = db()->prepare('SELECT stock FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$productId]);
        $stock = (int) ($stmt->fetchColumn() ?: 0);
        $cart[$productId] = max(0, min($quantity, self::MAX_QTY, $stock));
        if ($cart[$productId] === 0) {
            unset($cart[$productId]);
        }
        self::save($cart);
    }

    public static function remove(int $productId): void
    {
        $cart = self::raw();
        unset($cart[$productId]);
        self::save($cart);
    }

    public static function clear(): void
    {
        self::save([]);
    }

    /**
     * Restore a previously captured cart snapshot (for Undo toasts).
     */
    public static function restore(array $cart): void
    {
        $clean = [];
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id > 0 && $qty > 0) {
                $clean[$id] = min(self::MAX_QTY, $qty);
            }
        }
        self::save($clean);
    }

    public static function count(): int
    {
        $count = 0;
        foreach (self::raw() as $qty) {
            $count += (int) $qty;
        }
        return $count;
    }

    /**
     * Returns cart lines joined with fresh product data.
     */
    public static function detailed(): array
    {
        $cart = self::raw();
        if (empty($cart)) {
            return [];
        }

        $ids = array_map('intval', array_keys($cart));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.id IN ($placeholders) AND p.is_active = 1"
        );
        $stmt->execute($ids);
        $products = [];
        foreach ($stmt->fetchAll() as $row) {
            $products[(int) $row['id']] = $row;
        }

        $lines = [];
        $dirty = false;
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            if (!isset($products[$id])) {
                unset($cart[$id]);
                $dirty = true;
                continue;
            }
            $product = $products[$id];
            $qty = (int) $qty;
            $lineTotal = (float) $product['price'] * $qty;
            $lines[] = [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
                'in_stock' => (int) $product['stock'] >= $qty,
            ];
        }
        if ($dirty) {
            self::save($cart);
        }
        return $lines;
    }

    public static function totals(?array $lines = null): array
    {
        if ($lines === null) {
            $lines = self::detailed();
        }

        $subtotal = 0.0;
        foreach ($lines as $line) {
            $subtotal += (float) $line['line_total'];
        }

        $flat = (float) setting('shipping_flat_rate', 500);
        $threshold = (float) setting('free_shipping_threshold', 15000);
        $hasItems = $subtotal > 0;
        $qualifies = $hasItems && ($threshold <= 0 || $subtotal >= $threshold);
        $shipping = $hasItems && !$qualifies ? $flat : 0.0;
        $gap = $hasItems && !$qualifies ? max(0.0, $threshold - $subtotal) : 0.0;
        $progress = ($threshold > 0 && $hasItems) ? min(100, (int) round(($subtotal / $threshold) * 100)) : ($qualifies ? 100 : 0);

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'flat_rate' => $flat,
            'free_shipping_threshold' => $threshold,
            'free_shipping_gap' => $gap,
            'qualifies_free_shipping' => $qualifies,
            'progress' => $progress,
            'item_count' => count($lines),
        ];
    }
}
