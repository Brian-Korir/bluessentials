<?php

class CartController
{
    public function index(): void
    {
        $lines = Cart::detailed();
        $totals = Cart::totals($lines);

        render('storefront/cart', [
            'pageTitle' => 'Your cart',
            'metaDescription' => 'Review the items in your ' . setting('store_name') . ' cart before checking out.',
            'bodyClass' => 'page-cart',
            'lines' => $lines,
            'totals' => $totals,
        ]);
    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $buyNow = !empty($_POST['buy_now']);

        if ($productId <= 0) {
            flash('error', 'Please choose a valid product.');
            redirect('/shop');
        }

        $result = Cart::add($productId, $quantity);
        flash($result['ok'] ? 'success' : 'error', $result['message']);

        if ($buyNow && Cart::count() > 0) {
            redirect('/checkout');
        }

        redirect($this->safeReturnPath('/cart'));
    }

    public function update(): void
    {
        $quantities = $_POST['qty'] ?? [];
        if (!is_array($quantities)) {
            redirect('/cart');
        }

        $updated = 0;
        foreach ($quantities as $productId => $quantity) {
            $productId = (int) $productId;
            if ($productId <= 0) {
                continue;
            }
            Cart::update($productId, (int) $quantity);
            $updated++;
        }

        if ($updated > 0) {
            flash('success', 'Your cart has been updated.');
        }
        redirect('/cart');
    }

    public function remove(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            Cart::remove($productId);
            flash('success', 'Item removed from your cart.');
        }
        redirect('/cart');
    }

    public function clear(): void
    {
        Cart::clear();
        flash('success', 'Your cart is now empty.');
        redirect('/cart');
    }

    /**
     * Only allow local, single-slash return paths (prevents open redirects).
     */
    private function safeReturnPath(string $fallback): string
    {
        $target = trim((string) ($_POST['redirect_to'] ?? ''));
        if ($target === '' || $target[0] !== '/' || strpos($target, '//') === 0 || strpos($target, '\\') !== false) {
            return $fallback;
        }
        if (preg_match('/[\r\n]/', $target)) {
            return $fallback;
        }
        return $target;
    }
}
