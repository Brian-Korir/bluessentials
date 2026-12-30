<?php

class AdminProductController
{
    public function index(): void
    {
        require_admin();
        $pdo = db();

        $q = trim((string) ($_GET['q'] ?? ''));
        $categoryId = (int) ($_GET['category'] ?? 0);
        $status = (string) ($_GET['status'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $threshold = (int) setting('low_stock_threshold', 10);

        $where = ['1 = 1'];
        $params = [];

        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = '(p.name LIKE ? OR p.sku LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }
        if ($categoryId > 0) {
            $where[] = 'p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($status === 'active') {
            $where[] = 'p.is_active = 1';
        } elseif ($status === 'inactive') {
            $where[] = 'p.is_active = 0';
        } elseif ($status === 'low') {
            $where[] = 'p.stock <= ?';
            $params[] = $threshold;
        } elseif ($status === 'out') {
            $where[] = 'p.stock <= 0';
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE $whereSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE $whereSql
             ORDER BY p.updated_at DESC, p.id DESC
             LIMIT $perPage OFFSET $offset"
        );
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        $categories = category_options();

        $queryParams = [];
        if ($q !== '') {
            $queryParams['q'] = $q;
        }
        if ($categoryId > 0) {
            $queryParams['category'] = $categoryId;
        }
        if ($status !== '') {
            $queryParams['status'] = $status;
        }

        render('admin/products/index', [
            'pageTitle' => 'Products',
            'adminSection' => 'products',
            'products' => $products,
            'categories' => $categories,
            'filters' => ['q' => $q, 'category' => $categoryId, 'status' => $status],
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'queryParams' => $queryParams,
            'threshold' => $threshold,
        ], 'admin');
    }

    public function create(): void
    {
        require_admin();
        $this->renderForm(null, [
            'name' => '',
            'category_id' => '',
            'sku' => '',
            'slug' => '',
            'short_description' => '',
            'description' => '',
            'specs_text' => '',
            'price' => '',
            'compare_at_price' => '',
            'stock' => '0',
            'units_sold' => '0',
            'unit' => 'piece',
            'featured' => 0,
            'is_active' => 1,
        ], []);
    }

    public function store(): void
    {
        require_admin();
        $this->save(null);
    }

    public function edit(string $id): void
    {
        require_admin();
        $product = $this->findOrFail((int) $id);
        $input = [
            'name' => $product['name'],
            'category_id' => (int) $product['category_id'],
            'sku' => $product['sku'],
            'slug' => $product['slug'],
            'short_description' => $product['short_description'],
            'description' => $product['description'],
            'specs_text' => specs_to_text($product['specs']),
            'price' => $product['price'],
            'compare_at_price' => $product['compare_at_price'] !== null ? $product['compare_at_price'] : '',
            'stock' => (string) (int) $product['stock'],
            'units_sold' => (string) (int) $product['units_sold'],
            'unit' => $product['unit'],
            'featured' => (int) $product['featured'],
            'is_active' => (int) $product['is_active'],
        ];
        $this->renderForm($product, $input, []);
    }

    public function update(string $id): void
    {
        require_admin();
        $product = $this->findOrFail((int) $id);
        $this->save($product);
    }

    public function destroy(string $id): void
    {
        require_admin();
        $product = $this->findOrFail((int) $id);

        $stmt = db()->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([(int) $product['id']]);

        $this->deleteUploadedImage($product['image']);

        flash('success', '“' . $product['name'] . '” was deleted.');
        redirect('/admin/products');
    }

    private function findOrFail(int $id): array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) {
            abort(404, 'That product could not be found.');
        }
        return $product;
    }

    private function renderForm(?array $product, array $input, array $errors): void
    {
        $categories = category_options();
        $isEdit = $product !== null;

        render('admin/products/form', [
            'pageTitle' => $isEdit ? 'Edit product' : 'Add product',
            'adminSection' => 'products',
            'product' => $product,
            'input' => $input,
            'errors' => $errors,
            'categories' => $categories,
            'isEdit' => $isEdit,
            'formAction' => $isEdit ? url('/admin/products/' . (int) $product['id']) : url('/admin/products'),
        ], 'admin');
    }

    /**
     * Validate and persist a create/update request.
     */
    private function save(?array $existing): void
    {
        $pdo = db();
        $isEdit = $existing !== null;
        $ignoreId = $isEdit ? (int) $existing['id'] : null;

        $input = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
            'sku' => strtoupper(trim((string) ($_POST['sku'] ?? ''))),
            'slug' => trim((string) ($_POST['slug'] ?? '')),
            'short_description' => trim((string) ($_POST['short_description'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'specs_text' => trim((string) ($_POST['specs_text'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'compare_at_price' => trim((string) ($_POST['compare_at_price'] ?? '')),
            'stock' => trim((string) ($_POST['stock'] ?? '')),
            'units_sold' => trim((string) ($_POST['units_sold'] ?? '0')),
            'unit' => trim((string) ($_POST['unit'] ?? 'piece')),
            'featured' => !empty($_POST['featured']) ? 1 : 0,
            'is_active' => !empty($_POST['is_active']) ? 1 : 0,
            'image_url' => trim((string) ($_POST['image_url'] ?? '')),
        ];

        $errors = [];

        if ($input['name'] === '' || mb_strlen($input['name']) > 180) {
            $errors['name'] = 'Product name is required (max 180 characters).';
        }

        $categoryId = (int) $input['category_id'];
        $catCheck = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $catCheck->execute([$categoryId]);
        if ($categoryId <= 0 || (int) $catCheck->fetchColumn() === 0) {
            $errors['category_id'] = 'Please choose a category.';
        }

        if ($input['sku'] === '' || mb_strlen($input['sku']) > 60) {
            $errors['sku'] = 'SKU is required (max 60 characters).';
        } else {
            $skuSql = 'SELECT COUNT(*) FROM products WHERE sku = ?' . ($isEdit ? ' AND id <> ?' : '');
            $skuParams = $isEdit ? [$input['sku'], $ignoreId] : [$input['sku']];
            $skuCheck = $pdo->prepare($skuSql);
            $skuCheck->execute($skuParams);
            if ((int) $skuCheck->fetchColumn() > 0) {
                $errors['sku'] = 'That SKU is already used by another product.';
            }
        }

        if ($isEdit && $input['slug'] !== '') {
            $input['slug'] = slugify($input['slug']);
        } elseif ($input['slug'] !== '') {
            $input['slug'] = slugify($input['slug']);
        }

        if ($input['short_description'] === '' || mb_strlen($input['short_description']) > 255) {
            $errors['short_description'] = 'Short description is required (max 255 characters).';
        }
        if ($input['description'] === '') {
            $errors['description'] = 'Full description is required.';
        }
        if ($input['unit'] === '' || mb_strlen($input['unit']) > 40) {
            $errors['unit'] = 'Unit is required (max 40 characters), e.g. piece, pair, box of 100.';
        }

        $price = null;
        if ($input['price'] === '' || !is_numeric($input['price']) || (float) $input['price'] <= 0) {
            $errors['price'] = 'Enter a selling price greater than zero.';
        } else {
            $price = round((float) $input['price'], 2);
        }

        $compareAt = null;
        if ($input['compare_at_price'] !== '') {
            if (!is_numeric($input['compare_at_price']) || (float) $input['compare_at_price'] <= 0) {
                $errors['compare_at_price'] = 'Compare-at price must be a valid amount, or leave it blank.';
            } else {
                $compareAt = round((float) $input['compare_at_price'], 2);
                if ($price !== null && $compareAt <= $price) {
                    $errors['compare_at_price'] = 'Compare-at price should be higher than the selling price (or leave it blank).';
                }
            }
        }

        $stock = filter_var($input['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($stock === false) {
            $errors['stock'] = 'Stock must be a whole number (0 or more).';
        }

        $unitsSold = filter_var($input['units_sold'] === '' ? '0' : $input['units_sold'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($unitsSold === false) {
            $errors['units_sold'] = 'Units sold must be a whole number (0 or more).';
        }

        $specs = parse_specs($input['specs_text']);
        if (count($specs) > 30) {
            $errors['specs_text'] = 'Please keep specifications to 30 lines or fewer.';
        }

        // --- Image validation (no file moves yet) ---
        $file = $_FILES['image_file'] ?? null;
        $hasUpload = $file && isset($file['error']) && (int) $file['error'] !== UPLOAD_ERR_NO_FILE;
        $mime = null;
        $ext = null;
        $currentImage = $existing['image'] ?? '';
        $newImagePath = $currentImage;

        if ($hasUpload) {
            if ((int) $file['error'] !== UPLOAD_ERR_OK) {
                $errors['image_file'] = 'The image upload failed. Please try again.';
            } elseif ((int) $file['size'] > (int) config('uploads.max_bytes')) {
                $errors['image_file'] = 'Image is too large. Maximum size is ' . round(((int) config('uploads.max_bytes')) / 1048576, 1) . ' MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = (array) config('uploads.mimes');
                if (!$mime || !isset($allowed[$mime])) {
                    $errors['image_file'] = 'Unsupported image type. Upload a JPG, PNG, WebP or GIF file.';
                } else {
                    $ext = $allowed[$mime];
                }
            }
        }

        if (!$hasUpload && $input['image_url'] !== '') {
            if (preg_match('#^https?://#i', $input['image_url'])) {
                $newImagePath = $input['image_url'];
            } elseif (preg_match('#^(assets|uploads)/[A-Za-z0-9_\-./]+$#', $input['image_url']) && strpos($input['image_url'], '..') === false) {
                $newImagePath = $input['image_url'];
            } else {
                $errors['image_url'] = 'Enter a full https:// image URL, or a local path starting with assets/ or uploads/.';
            }
        }

        if (!$hasUpload && $input['image_url'] === '' && $currentImage === '') {
            $errors['image_file'] = 'Upload a product image, or provide an image URL/path.';
        }

        if (!empty($errors)) {
            http_response_code(422);
            $this->renderForm($existing, $input, $errors);
            return;
        }

        // --- Move uploaded file (all validation passed) ---
        $newlyUploaded = null;
        if ($hasUpload) {
            $uploadDir = (string) config('uploads.dir');
            if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                http_response_code(422);
                $errors['image_file'] = 'Upload folder could not be created. Check permissions on public/uploads.';
                $this->renderForm($existing, $input, $errors);
                return;
            }

            $baseName = slugify(pathinfo((string) $file['name'], PATHINFO_FILENAME));
            if ($baseName === '' || $baseName === 'item') {
                $baseName = 'product';
            }
            $fileName = substr($baseName, 0, 48) . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destination = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;

            if (!is_writable($uploadDir) || !move_uploaded_file($file['tmp_name'], $destination)) {
                http_response_code(422);
                $errors['image_file'] = 'The image could not be saved. Check that public/uploads/products is writable.';
                $this->renderForm($existing, $input, $errors);
                return;
            }

            $newlyUploaded = $destination;
            $newImagePath = rtrim((string) config('uploads.relative'), '/') . '/' . $fileName;
        }

        $baseSlug = $input['slug'] !== '' ? $input['slug'] : slugify($input['name']);
        $slug = $this->uniqueSlug($baseSlug, $ignoreId);
        $specsJson = empty($specs) ? null : json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $params = [
            $categoryId,
            $input['name'],
            $slug,
            $input['sku'],
            $input['short_description'],
            $input['description'],
            $specsJson,
            $price,
            $compareAt,
            (int) $stock,
            (int) $unitsSold,
            $input['unit'],
            $newImagePath,
            (int) $input['featured'],
            (int) $input['is_active'],
        ];

        try {
            if ($isEdit) {
                $sql = "UPDATE products SET
                            category_id = ?, name = ?, slug = ?, sku = ?, short_description = ?, description = ?, specs = ?,
                            price = ?, compare_at_price = ?, stock = ?, units_sold = ?, unit = ?, image = ?, featured = ?, is_active = ?
                        WHERE id = ?";
                $params[] = $ignoreId;
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
            } else {
                $sql = "INSERT INTO products
                            (category_id, name, slug, sku, short_description, description, specs,
                             price, compare_at_price, stock, units_sold, unit, image, featured, is_active)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
            }
        } catch (Throwable $e) {
            if ($newlyUploaded !== null && is_file($newlyUploaded)) {
                @unlink($newlyUploaded);
            }
            throw $e;
        }

        if ($isEdit && $newlyUploaded !== null) {
            $this->deleteUploadedImage($currentImage);
        }

        $productAction = !empty($input['is_active']) ? [
            'label' => 'View in store',
            'url' => url('/product/' . $slug),
            'target' => '_blank',
        ] : [];
        flash('success', $isEdit ? 'Product updated successfully.' : 'Product created successfully.', 'toast', $productAction);
        redirect('/admin/products');
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $pdo = db();
        $base = slugify($base);
        $candidate = $base;
        $suffix = 2;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM products WHERE slug = ?' . ($ignoreId !== null ? ' AND id <> ?' : '');
            $params = $ignoreId !== null ? [$candidate, $ignoreId] : [$candidate];
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $candidate;
            }
            $candidate = $base . '-' . $suffix;
            $suffix++;
        }
    }

    private function deleteUploadedImage($image): void
    {
        $image = (string) $image;
        $prefix = rtrim((string) config('uploads.relative'), '/') . '/';
        if ($image !== '' && strpos($image, $prefix) === 0 && strpos($image, '..') === false) {
            $file = ROOT_PATH . '/public/' . $image;
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
}
