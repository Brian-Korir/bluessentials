<?php

class StorefrontController
{
    public function home(): void
    {
        $pdo = db();

        $featured = $pdo->query(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1 AND p.featured = 1
             ORDER BY p.id ASC
             LIMIT 8"
        )->fetchAll();

        if (count($featured) < 4) {
            $featured = $pdo->query(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM products p
                 INNER JOIN categories c ON c.id = p.category_id
                 WHERE p.is_active = 1
                 ORDER BY p.featured DESC, p.id ASC
                 LIMIT 8"
            )->fetchAll();
        }

        $newArrivals = $pdo->query(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT 8"
        )->fetchAll();

        $bestSellers = $pdo->query(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1
             ORDER BY p.units_sold DESC, p.name ASC
             LIMIT 8"
        )->fetchAll();

        $categories = nav_categories();

        $stats = [
            'products' => (int) $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
            'categories' => count($categories),
            'subcategories' => (int) $pdo->query("SELECT COUNT(*) FROM categories WHERE parent_id IS NOT NULL")->fetchColumn(),
        ];

        render('storefront/home', [
            'pageTitle' => null,
            'metaDescription' => setting('store_tagline') . ' Shop fasteners, fixings, door hardware, MDF fittings, tapes, bathroom accessories and chrome pipes.',
            'bodyClass' => 'page-home',
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'bestSellers' => $bestSellers,
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    public function shop(): void
    {
        $pdo = db();

        $categorySlug = trim((string) ($_GET['category'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'featured');
        $inStock = !empty($_GET['in_stock']);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 9;

        $categories = nav_categories();

        $activeCategory = null;
        $activeParent = null;
        if ($categorySlug !== '') {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $categorySlug) {
                    $activeCategory = $cat;
                    break;
                }
                foreach ($cat['children'] as $child) {
                    if ($child['slug'] === $categorySlug) {
                        $activeCategory = $child;
                        $activeParent = $cat;
                        break 2;
                    }
                }
            }
            if ($activeCategory === null) {
                $categorySlug = '';
            }
        }

        $where = ['p.is_active = 1'];
        $params = [];

        if ($activeCategory !== null) {
            $ids = [(int) $activeCategory['id']];
            if ($activeParent === null) {
                foreach ($activeCategory['children'] as $child) {
                    $ids[] = (int) $child['id'];
                }
            }
            $placeholders = implode(', ', array_fill(0, count($ids), '?'));
            $where[] = "p.category_id IN ($placeholders)";
            foreach ($ids as $id) {
                $params[] = $id;
            }
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.short_description LIKE ? OR c.name LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($inStock) {
            $where[] = 'p.stock > 0';
        }

        $sorts = [
            'featured' => 'p.featured DESC, p.id ASC',
            'newest' => 'p.created_at DESC, p.id DESC',
            'best_selling' => 'p.units_sold DESC, p.id ASC',
            'price_asc' => 'p.price ASC, p.name ASC',
            'price_desc' => 'p.price DESC, p.name ASC',
            'name_asc' => 'p.name ASC',
        ];
        if (!isset($sorts[$sort])) {
            $sort = 'featured';
        }
        $orderBy = $sorts[$sort];
        $whereSql = implode(' AND ', $where);

        $countStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE $whereSql"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE $whereSql
                ORDER BY $orderBy
                LIMIT $perPage OFFSET $offset";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        $queryParams = [];
        if ($categorySlug !== '') {
            $queryParams['category'] = $categorySlug;
        }
        if ($search !== '') {
            $queryParams['q'] = $search;
        }
        if ($sort !== 'featured') {
            $queryParams['sort'] = $sort;
        }
        if ($inStock) {
            $queryParams['in_stock'] = '1';
        }

        render('storefront/shop', [
            'pageTitle' => $activeCategory ? $activeCategory['name'] : ($search !== '' ? 'Search results' : 'Shop all products'),
            'metaDescription' => $activeCategory && !empty($activeCategory['description'])
                ? $activeCategory['description']
                : 'Browse fasteners, fixings, door accessories, MDF fittings, tapes, bathroom accessories and chrome pipes from Blue Essentials Ltd.',
            'bodyClass' => 'page-shop',
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeParent' => $activeParent,
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => [
                'category' => $categorySlug,
                'q' => $search,
                'sort' => $sort,
                'in_stock' => $inStock,
            ],
            'queryParams' => $queryParams,
        ]);
    }

    public function product(string $slug): void
    {
        $pdo = db();

        $stmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1
             LIMIT 1"
        );
        $stmt->execute([$slug]);
        $product = $stmt->fetch();

        if (!$product) {
            abort(404, 'That product is no longer available or may have been moved.');
        }

        // Work out the product's category group (same subcategory, siblings and parent)
        // so related products stay relevant without leaking into unrelated departments.
        $parentCategory = null;
        $groupIds = [(int) $product['category_id']];
        foreach (nav_categories() as $cat) {
            if ((int) $cat['id'] === (int) $product['category_id']) {
                foreach ($cat['children'] as $child) {
                    $groupIds[] = (int) $child['id'];
                }
                break;
            }
            foreach ($cat['children'] as $child) {
                if ((int) $child['id'] === (int) $product['category_id']) {
                    $parentCategory = $cat;
                    $groupIds = [(int) $cat['id']];
                    foreach ($cat['children'] as $sibling) {
                        $groupIds[] = (int) $sibling['id'];
                    }
                    break 2;
                }
            }
        }
        $groupIds = array_values(array_unique($groupIds));
        $placeholders = implode(', ', array_fill(0, count($groupIds), '?'));
        $relatedStmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.category_id IN ($placeholders) AND p.id <> ? AND p.is_active = 1
             ORDER BY p.featured DESC, p.units_sold DESC, p.id ASC
             LIMIT 4"
        );
        $relatedStmt->execute(array_merge($groupIds, [(int) $product['id']]));
        $related = $relatedStmt->fetchAll();

        if (count($related) < 4) {
            $fallback = $pdo->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM products p
                 INNER JOIN categories c ON c.id = p.category_id
                 WHERE p.id <> ? AND p.is_active = 1
                 ORDER BY p.featured DESC, p.units_sold DESC, p.id ASC
                 LIMIT 4"
            );
            $fallback->execute([(int) $product['id']]);
            $seen = [(int) $product['id']];
            foreach ($related as $row) {
                $seen[] = (int) $row['id'];
            }
            foreach ($fallback->fetchAll() as $row) {
                if (count($related) >= 4) {
                    break;
                }
                if (!in_array((int) $row['id'], $seen, true)) {
                    $related[] = $row;
                    $seen[] = (int) $row['id'];
                }
            }
        }

        render('storefront/product', [
            'pageTitle' => $product['name'],
            'metaDescription' => $product['short_description'],
            'bodyClass' => 'page-product',
            'product' => $product,
            'specs' => specs_decode($product['specs']),
            'related' => $related,
            'parentCategory' => $parentCategory,
        ]);
    }

    public function about(): void
    {
        $pdo = db();
        $stats = [
            'product_lines' => (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
            'departments' => count(nav_categories()),
        ];

        render('storefront/about', [
            'pageTitle' => 'About us',
            'metaDescription' => 'Blue Essentials Ltd is a Kenyan enterprise importing and supplying fasteners, fixings, fittings and accessories for the building and interiors industry.',
            'bodyClass' => 'page-about',
            'stats' => $stats,
        ]);
    }

    public function contact(): void
    {
        $this->renderContact([
            'name' => '',
            'email' => '',
            'phone' => '',
            'subject' => '',
            'message' => '',
        ], []);
    }

    public function contactSubmit(): void
    {
        $old = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'subject' => trim((string) ($_POST['subject'] ?? '')),
            'message' => trim((string) ($_POST['message'] ?? '')),
        ];
        $errors = [];

        // Honeypot: real visitors never see or fill this field.
        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            flash('success', 'Thank you — your message has been received. Our team will get back to you during business hours.', 'milestone');
            redirect('/contact#contact-form');
        }

        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 150) {
            $errors['name'] = 'Please enter your name (2 – 150 characters).';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 190) {
            $errors['email'] = 'Enter a valid email address, for example name@example.com.';
        }
        if ($old['phone'] !== '') {
            $digits = preg_replace('/\D/', '', $old['phone']);
            if (mb_strlen($old['phone']) > 40 || !preg_match('/^\+?[0-9][0-9\s\-()]{6,19}$/', $old['phone']) || strlen((string) $digits) < 7) {
                $errors['phone'] = 'Enter a valid phone number, e.g. 0712 345 678, or leave it blank.';
            }
        }
        if (mb_strlen($old['subject']) < 2 || mb_strlen($old['subject']) > 150) {
            $errors['subject'] = 'Please add a short subject (2 – 150 characters).';
        }
        if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 4000) {
            $errors['message'] = 'Please tell us a little more (10 – 4,000 characters).';
        }

        if (!empty($errors)) {
            http_response_code(422);
            $this->renderContact($old, $errors);
            return;
        }

        $stmt = db()->prepare(
            'INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $old['name'],
            strtolower($old['email']),
            $old['phone'] !== '' ? $old['phone'] : null,
            $old['subject'],
            $old['message'],
        ]);

        flash('success', 'Thank you — your message has been received. Our team will get back to you during business hours.', 'milestone');
        redirect('/contact#contact-form');
    }

    public function faq(): void
    {
        render('storefront/faq', [
            'pageTitle' => 'Frequently asked questions',
            'metaDescription' => 'Answers about ordering, delivery, payment, returns and trade supply from Blue Essentials Ltd.',
            'bodyClass' => 'page-faq',
        ]);
    }

    public function deliveryReturns(): void
    {
        render('storefront/delivery-returns', [
            'pageTitle' => 'Delivery & returns',
            'metaDescription' => 'Delivery areas, timelines, fees and our 30-day returns policy for Blue Essentials Ltd orders.',
            'bodyClass' => 'page-delivery',
        ]);
    }

    public function privacy(): void
    {
        render('storefront/privacy', [
            'pageTitle' => 'Privacy policy',
            'metaDescription' => 'How Blue Essentials Ltd collects, uses and protects the information you share with us.',
            'bodyClass' => 'page-privacy',
        ]);
    }

    private function renderContact(array $old, array $errors): void
    {
        render('storefront/contact', [
            'pageTitle' => 'Contact us',
            'metaDescription' => 'Talk to the Blue Essentials Ltd team about stock, trade pricing, bulk orders and delivery.',
            'bodyClass' => 'page-contact',
            'old' => $old,
            'errors' => $errors,
        ]);
    }
}
