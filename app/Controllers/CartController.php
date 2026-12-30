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
        if ($result['ok']) {
            unset($_SESSION['_cart_undo']);
        }

        if ($buyNow && Cart::count() > 0) {
            if (!$result['ok']) {
                flash('error', $result['message']);
            }
            redirect('/checkout');
        }

        if ($result['ok']) {
            flash('success', $result['message'], 'toast', [
                'label' => 'View cart',
                'url' => url('/cart'),
            ]);
        } else {
            $needsReview = strpos($result['message'], 'available') !== false;
            flash('error', $result['message'], 'toast', $needsReview ? [
                'label' => 'Review cart',
                'url' => url('/cart'),
            ] : []);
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
            unset($_SESSION['_cart_undo']);
            // Quantity tweaks are small steps: a lightweight inline cue, not a toast.
            flash('success', 'Your cart has been updated.', 'inline');
        }
        redirect('/cart');
    }

    public function remove(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $before = Cart::raw();
            if (array_key_exists($productId, $before)) {
                $_SESSION['_cart_undo'] = ['cart' => $before];
                Cart::remove($productId);
                flash('success', 'Item removed from your cart.', 'toast', [
                    'label' => 'Undo',
                    'url' => url('/cart/undo'),
                    'method' => 'post',
                ]);
            }
        }
        redirect('/cart');
    }

    public function clear(): void
    {
        $before = Cart::raw();
        if (!empty($before)) {
            $_SESSION['_cart_undo'] = ['cart' => $before];
        }
        Cart::clear();
        flash('success', 'Your cart is now empty.', 'toast', !empty($before) ? [
            'label' => 'Undo',
            'url' => url('/cart/undo'),
            'method' => 'post',
        ] : []);
        redirect('/cart');
    }

    public function undo(): void
    {
        $snapshot = $_SESSION['_cart_undo']['cart'] ?? null;
        unset($_SESSION['_cart_undo']);
        if (!is_array($snapshot) || empty($snapshot)) {
            flash('info', 'There was nothing left to restore.', 'inline');
            redirect('/cart');
        }

        Cart::restore($snapshot);
        flash('success', 'Your cart has been restored.', 'toast', [
            'label' => 'Checkout',
            'url' => url('/checkout'),
        ]);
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
