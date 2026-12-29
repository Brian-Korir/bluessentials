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

        $categories = $pdo->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
             FROM categories c
             ORDER BY c.id ASC"
        )->fetchAll();

        $stats = [
            'products' => (int) $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
            'categories' => count($categories),
        ];

        render('storefront/home', [
            'pageTitle' => null,
            'metaDescription' => setting('store_tagline') . ' Shop hinges, plumbing fittings, fasteners, tiles and site essentials with fast delivery.',
            'bodyClass' => 'page-home',
            'featured' => $featured,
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

        $categories = $pdo->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
             FROM categories c
             ORDER BY c.id ASC"
        )->fetchAll();

        $activeCategory = null;
        if ($categorySlug !== '') {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $categorySlug) {
                    $activeCategory = $cat;
                    break;
                }
            }
            if ($activeCategory === null) {
                $categorySlug = '';
            }
        }

        $where = ['p.is_active = 1'];
        $params = [];

        if ($activeCategory !== null) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $activeCategory['id'];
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
            'metaDescription' => $activeCategory
                ? $activeCategory['description']
                : 'Browse trade-grade door hardware, plumbing fittings, fasteners, tiles and site essentials.',
            'bodyClass' => 'page-shop',
            'categories' => $categories,
            'activeCategory' => $activeCategory,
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

        $relatedStmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = ? AND p.id <> ? AND p.is_active = 1
             ORDER BY p.featured DESC, p.id ASC
             LIMIT 4"
        );
        $relatedStmt->execute([(int) $product['category_id'], (int) $product['id']]);

        render('storefront/product', [
            'pageTitle' => $product['name'],
            'metaDescription' => $product['short_description'],
            'bodyClass' => 'page-product',
            'product' => $product,
            'specs' => specs_decode($product['specs']),
            'related' => $relatedStmt->fetchAll(),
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
            'metaDescription' => 'BluEssentials Hardware imports and supplies trade-grade construction and household hardware across Kenya.',
            'bodyClass' => 'page-about',
            'stats' => $stats,
        ]);
    }

    public function contact(): void
    {
        render('storefront/contact', [
            'pageTitle' => 'Contact us',
            'metaDescription' => 'Talk to the BluEssentials Hardware team about stock, trade pricing, bulk orders and delivery.',
            'bodyClass' => 'page-contact',
        ]);
    }
}
