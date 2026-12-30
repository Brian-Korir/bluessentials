<?php

class AdminCategoryController
{
    public function index(): void
    {
        require_admin();

        $categories = db()->query(
            "SELECT c.*, p.name AS parent_name,
                    (SELECT COUNT(*) FROM products x WHERE x.category_id = c.id) AS product_count,
                    (SELECT COUNT(*) FROM categories ch WHERE ch.parent_id = c.id) AS child_count
             FROM categories c
             LEFT JOIN categories p ON p.id = c.parent_id
             ORDER BY COALESCE(c.parent_id, c.id) ASC, c.parent_id IS NOT NULL ASC, c.id ASC"
        )->fetchAll();

        render('admin/categories/index', [
            'pageTitle' => 'Categories',
            'adminSection' => 'categories',
            'categories' => $categories,
            'parentOptions' => db()->query('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name ASC')->fetchAll(),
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

        $stmt = db()->prepare('INSERT INTO categories (parent_id, name, slug, description, icon) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$data['parent_id'], $data['name'], $data['slug'], $data['description'], $data['icon']]);
        flash('success', 'Category "' . $data['name'] . '" was created.', 'toast', [
            'label' => 'View in store',
            'url' => url('/shop?category=' . rawurlencode($data['slug'])),
            'target' => '_blank',
        ]);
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
            'parentOptions' => $this->parentOptions((int) $category['id']),
            'hasChildren' => $this->childCount((int) $category['id']) > 0,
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
                    'parent_id' => $data['parent_id'],
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'slug' => trim((string) ($_POST['slug'] ?? '')),
                    'description' => trim((string) ($_POST['description'] ?? '')),
                    'icon' => (string) ($_POST['icon'] ?? 'box'),
                ]),
                'parentOptions' => $this->parentOptions((int) $category['id']),
                'hasChildren' => $this->childCount((int) $category['id']) > 0,
                'icons' => $this->allowedIcons(),
                'errors' => $data['errors'],
                'formAction' => url('/admin/categories/' . (int) $category['id']),
            ], 'admin');
            return;
        }

        $stmt = db()->prepare('UPDATE categories SET parent_id = ?, name = ?, slug = ?, description = ?, icon = ? WHERE id = ?');
        $stmt->execute([$data['parent_id'], $data['name'], $data['slug'], $data['description'], $data['icon'], (int) $category['id']]);
        flash('success', 'Category updated successfully.', 'toast', [
            'label' => 'View in store',
            'url' => url('/shop?category=' . rawurlencode($data['slug'])),
            'target' => '_blank',
        ]);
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

        $childCount = $this->childCount((int) $category['id']);
        if ($childCount > 0) {
            flash('error', '“' . $category['name'] . '” still has ' . $childCount . ' sub-categor' . ($childCount === 1 ? 'y' : 'ies') . '. Move or delete them before removing the category.');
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

    private function childCount(int $id): int
    {
        $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE parent_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Top-level categories that can act as a parent (excluding the category itself).
     */
    private function parentOptions(int $ignoreId): array
    {
        $stmt = db()->prepare('SELECT id, name FROM categories WHERE parent_id IS NULL AND id <> ? ORDER BY name ASC');
        $stmt->execute([$ignoreId]);
        return $stmt->fetchAll();
    }

    private function allowedIcons(): array
    {
        return [
            'bolt' => 'Fastener / bolt',
            'screw' => 'Screw / fixing',
            'cabinet' => 'Cabinet / MDF fittings',
            'door' => 'Door',
            'lock' => 'Lock / door hardware',
            'tape' => 'Tape / roll',
            'bath' => 'Bathroom / bath',
            'pipe' => 'Pipe / pipework',
            'droplet' => 'Plumbing / droplet',
            'tile' => 'Tiles / grid',
            'truck' => 'Delivery / site',
            'box' => 'General / box',
        ];
    }

    /**
     * @return array{parent_id:?int,name:string,slug:string,description:?string,icon:string,errors:array}
     */
    private function validatedInput(?int $ignoreId): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $icon = (string) ($_POST['icon'] ?? 'box');
        $parentRaw = trim((string) ($_POST['parent_id'] ?? ''));
        $parentId = $parentRaw === '' ? null : (int) $parentRaw;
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

        if ($parentId !== null) {
            if ($parentId <= 0) {
                $errors['parent_id'] = 'Choose a valid parent category, or leave it as a top-level department.';
                $parentId = null;
            } elseif ($ignoreId !== null && $parentId === $ignoreId) {
                $errors['parent_id'] = 'A category cannot be its own parent.';
                $parentId = null;
            } else {
                $parentStmt = db()->prepare('SELECT id, parent_id, name FROM categories WHERE id = ? LIMIT 1');
                $parentStmt->execute([$parentId]);
                $parent = $parentStmt->fetch();
                if (!$parent) {
                    $errors['parent_id'] = 'The selected parent category does not exist.';
                    $parentId = null;
                } elseif ($parent['parent_id'] !== null) {
                    $errors['parent_id'] = 'Parent category must be a top-level department — sub-categories cannot be nested more than one level deep.';
                    $parentId = null;
                } elseif ($ignoreId !== null && $this->childCount($ignoreId) > 0) {
                    $errors['parent_id'] = 'This category has sub-categories. Move or delete them before nesting it under another department.';
                    $parentId = null;
                }
            }
        }

        $slug = slugify($slugInput !== '' ? $slugInput : $name);
        $slug = $this->uniqueSlug($slug, $ignoreId);

        return [
            'parent_id' => $parentId,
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
