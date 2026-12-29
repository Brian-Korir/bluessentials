<?php

class AdminCategoryController
{
    public function index(): void
    {
        require_admin();

        $categories = db()->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c
             ORDER BY c.id ASC"
        )->fetchAll();

        render('admin/categories/index', [
            'pageTitle' => 'Categories',
            'adminSection' => 'categories',
            'categories' => $categories,
            'icons' => $this->allowedIcons(),
        ], 'admin');
    }

    public function store(): void
    {
        require_admin();
        $data = $this->validatedInput(null);
        if (!empty($data['errors'])) {
            flash('error', reset($data['errors']));
            redirect('/admin/categories');
        }

        $stmt = db()->prepare('INSERT INTO categories (name, slug, description, icon) VALUES (?, ?, ?, ?)');
        $stmt->execute([$data['name'], $data['slug'], $data['description'], $data['icon']]);
        flash('success', 'Category “' . $data['name'] . '” was created.');
        redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        require_admin();
        $category = $this->findOrFail((int) $id);

        render('admin/categories/form', [
            'pageTitle' => 'Edit category',
            'adminSection' => 'categories',
            'category' => $category,
            'icons' => $this->allowedIcons(),
            'errors' => [],
            'formAction' => url('/admin/categories/' . (int) $category['id']),
        ], 'admin');
    }

    public function update(string $id): void
    {
        require_admin();
        $category = $this->findOrFail((int) $id);
        $data = $this->validatedInput((int) $category['id']);

        if (!empty($data['errors'])) {
            http_response_code(422);
            render('admin/categories/form', [
                'pageTitle' => 'Edit category',
                'adminSection' => 'categories',
                'category' => array_merge($category, [
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'slug' => trim((string) ($_POST['slug'] ?? '')),
                    'description' => trim((string) ($_POST['description'] ?? '')),
                    'icon' => (string) ($_POST['icon'] ?? 'box'),
                ]),
                'icons' => $this->allowedIcons(),
                'errors' => $data['errors'],
                'formAction' => url('/admin/categories/' . (int) $category['id']),
            ], 'admin');
            return;
        }

        $stmt = db()->prepare('UPDATE categories SET name = ?, slug = ?, description = ?, icon = ? WHERE id = ?');
        $stmt->execute([$data['name'], $data['slug'], $data['description'], $data['icon'], (int) $category['id']]);
        flash('success', 'Category updated successfully.');
        redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        require_admin();
        $category = $this->findOrFail((int) $id);

        $countStmt = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $countStmt->execute([(int) $category['id']]);
        $count = (int) $countStmt->fetchColumn();

        if ($count > 0) {
            flash('error', '“' . $category['name'] . '” still has ' . $count . ' product(s). Move or delete them before removing the category.');
            redirect('/admin/categories');
        }

        $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([(int) $category['id']]);
        flash('success', 'Category “' . $category['name'] . '” was deleted.');
        redirect('/admin/categories');
    }

    private function findOrFail(int $id): array
    {
        $stmt = db()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        if (!$category) {
            abort(404, 'That category could not be found.');
        }
        return $category;
    }

    private function allowedIcons(): array
    {
        return [
            'door' => 'Door',
            'droplet' => 'Plumbing / droplet',
            'bolt' => 'Fastener / bolt',
            'tile' => 'Tiles / grid',
            'truck' => 'Delivery / site',
            'box' => 'General / box',
        ];
    }

    /**
     * @return array{name:string,slug:string,description:?string,icon:string,errors:array}
     */
    private function validatedInput(?int $ignoreId): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $icon = (string) ($_POST['icon'] ?? 'box');
        $errors = [];

        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Category name is required (max 100 characters).';
        }
        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Description must be 255 characters or fewer.';
        }
        if (!array_key_exists($icon, $this->allowedIcons())) {
            $icon = 'box';
        }

        $slug = slugify($slugInput !== '' ? $slugInput : $name);
        $slug = $this->uniqueSlug($slug, $ignoreId);

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $description !== '' ? $description : null,
            'icon' => $icon,
            'errors' => $errors,
        ];
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $candidate = $base;
        $suffix = 2;
        while (true) {
            $sql = 'SELECT COUNT(*) FROM categories WHERE slug = ?' . ($ignoreId !== null ? ' AND id <> ?' : '');
            $params = $ignoreId !== null ? [$candidate, $ignoreId] : [$candidate];
            $stmt = db()->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $candidate;
            }
            $candidate = $base . '-' . $suffix;
            $suffix++;
        }
    }
}
