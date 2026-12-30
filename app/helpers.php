<?php
/**
 * Shared helper functions for the storefront and admin panel.
 */

/* --------------------------------------------------------------------------
 * Configuration & database
 * ----------------------------------------------------------------------- */

function config(?string $key = null, $default = null)
{
    static $config = null;
    if ($config === null) {
        $config = require ROOT_PATH . '/app/config.php';
    }
    if ($key === null) {
        return $config;
    }

    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (is_array($value) && array_key_exists($segment, $value)) {
            $value = $value[$segment];
        } else {
            return $default;
        }
    }
    return $value;
}

function db(): PDO
{
    return Database::pdo();
}

/* --------------------------------------------------------------------------
 * Output, URLs & views
 * ----------------------------------------------------------------------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $publicDir = realpath(ROOT_PATH . '/public');

    if ($docRoot && $publicDir) {
        $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
        $publicDir = str_replace('\\', '/', $publicDir);
        if (stripos($publicDir, $docRoot) === 0) {
            $base = rtrim(substr($publicDir, strlen($docRoot)), '/');
            return $base;
        }
    }

    $dir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
    $base = ($dir === '/' || $dir === '.' || $dir === '') ? '' : rtrim($dir, '/');
    return $base;
}

function url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    if ($path !== '' && $path[0] === '#') {
        return $path;
    }
    return base_url() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $full = ROOT_PATH . '/public/' . ltrim($path, '/');
    $version = is_file($full) ? (string) filemtime($full) : '1';
    return url($path) . '?v=' . $version;
}

function redirect(string $path): void
{
    if (!preg_match('#^https?://#i', $path)) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

function render(string $view, array $data = [], ?string $layout = 'main'): void
{
    $viewFile = ROOT_PATH . '/views/' . $view . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $view);
    }

    extract($data, EXTR_SKIP);

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    if ($layout === null) {
        echo $content;
        return;
    }

    $layoutFile = ROOT_PATH . '/views/layouts/' . $layout . '.php';
    if (!is_file($layoutFile)) {
        throw new RuntimeException('Layout not found: ' . $layout);
    }
    require $layoutFile;
}

function abort(int $code, string $message = ''): void
{
    http_response_code($code);
    $titles = [
        400 => 'Bad request',
        403 => 'Access denied',
        404 => 'Page not found',
        419 => 'Session expired',
        500 => 'Something went wrong',
    ];
    $title = $titles[$code] ?? 'Error';
    try {
        render('errors/error', [
            'code' => $code,
            'title' => $title,
            'message' => $message !== '' ? $message : 'The request could not be completed.',
            'pageTitle' => $title,
        ], 'main');
    } catch (Throwable $e) {
        echo '<h1>' . e($title) . '</h1><p>' . e($message) . '</p>';
    }
    exit;
}

function is_post(): bool
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST';
}

/* --------------------------------------------------------------------------
 * CSRF protection & flash messages
 * ----------------------------------------------------------------------- */

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['_csrf'] ?? '';
    return is_string($token) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}

/**
 * Queue a one-time flash message.
 *
 * Tiers:
 * - null      Context default (errors stay inline in admin, success/info toast)
 * - 'inline'  Lightweight cue for small steps (consumed by render_inline_cues())
 * - 'toast'   Action-toast for reversible tasks (optional CTA / undo)
 * - 'milestone' Full confirmation state for high-stakes milestones
 *
 * @param array{label?:string,url?:string,method?:string,target?:string} $action
 */
function flash(string $type, string $message, ?string $tier = null, array $action = []): void
{
    if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        $_SESSION['_flash'] = [];
    }
    $entry = ['type' => $type, 'message' => $message];
    if ($tier !== null) {
        $entry['tier'] = $tier;
    }
    if (!empty($action['label']) && !empty($action['url'])) {
        $entry['action'] = $action;
    }
    $_SESSION['_flash'][] = $entry;
}

/**
 * Read and clear queued flashes. Pass a tier to consume only that tier and
 * leave the rest for the layout (or another section of the page).
 */
function take_flashes(?string $tier = null): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    if (!is_array($flashes)) {
        unset($_SESSION['_flash']);
        return [];
    }
    if ($tier === null) {
        unset($_SESSION['_flash']);
        return array_values($flashes);
    }

    $matched = [];
    $remaining = [];
    foreach ($flashes as $flash) {
        if (($flash['tier'] ?? null) === $tier) {
            $matched[] = $flash;
        } else {
            $remaining[] = $flash;
        }
    }
    if (empty($remaining)) {
        unset($_SESSION['_flash']);
    } else {
        $_SESSION['_flash'] = array_values($remaining);
    }
    return $matched;
}

/**
 * Render any queued lightweight inline cues (small-step feedback).
 */
function render_inline_cues(): string
{
    $html = '';
    foreach (take_flashes('inline') as $cue) {
        $type = in_array(($cue['type'] ?? ''), ['success', 'error', 'info'], true) ? $cue['type'] : 'info';
        $iconName = $type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert' : 'info');
        $html .= '<div class="inline-cue inline-cue-' . e($type) . '" role="status" data-inline-cue>'
            . icon($iconName, 'icon-sm')
            . '<span>' . e((string) ($cue['message'] ?? '')) . '</span>'
            . '</div>';
    }
    return $html;
}

/* --------------------------------------------------------------------------
 * Store settings & formatting
 * ----------------------------------------------------------------------- */

function settings(bool $refresh = false): array
{
    static $cache = null;
    if ($cache === null || $refresh) {
        $cache = [];
        try {
            $rows = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
            if (is_array($rows)) {
                $cache = $rows;
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache;
}

function setting(string $key, $default = '')
{
    $all = settings();
    if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
        return $all[$key];
    }
    return $default;
}

function money($amount, bool $withSymbol = true): string
{
    $symbol = (string) setting('currency_symbol', 'KSh');
    $amount = (float) $amount;
    $decimals = abs($amount - round($amount)) > 0.004 ? 2 : 0;
    $formatted = number_format($amount, $decimals);
    return $withSymbol ? $symbol . ' ' . $formatted : $formatted;
}

function discount_percent($price, $compareAtPrice): int
{
    $price = (float) $price;
    $compare = (float) $compareAtPrice;
    if ($compare <= $price || $compare <= 0) {
        return 0;
    }
    return (int) round((($compare - $price) / $compare) * 100);
}

function product_image($image): string
{
    $image = trim((string) $image);
    if ($image === '') {
        return url('assets/img/product-placeholder.svg');
    }
    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }
    return url($image);
}

function product_stock_state(int $stock, int $lowThreshold = null): array
{
    $threshold = $lowThreshold === null ? (int) setting('low_stock_threshold', 10) : $lowThreshold;
    if ($stock <= 0) {
        return ['key' => 'out', 'label' => 'Out of stock'];
    }
    if ($stock <= $threshold) {
        return ['key' => 'low', 'label' => 'Only ' . $stock . ' left'];
    }
    return ['key' => 'in', 'label' => 'In stock'];
}

function slugify(string $text): string
{
    $text = trim($text);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($converted !== false) {
            $text = $converted;
        }
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    return $text !== '' ? $text : 'item';
}

function parse_specs(string $text): array
{
    $specs = [];
    foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, ':') === false) {
            continue;
        }
        list($label, $value) = explode(':', $line, 2);
        $label = trim($label);
        $value = trim($value);
        if ($label !== '' && $value !== '') {
            $specs[$label] = $value;
        }
    }
    return $specs;
}

function specs_to_text($specs): string
{
    $lines = [];
    foreach (specs_decode($specs) as $label => $value) {
        $lines[] = $label . ': ' . $value;
    }
    return implode("\n", $lines);
}

function specs_decode($specs): array
{
    if (is_array($specs)) {
        return $specs;
    }
    if (!is_string($specs) || trim($specs) === '') {
        return [];
    }
    $decoded = json_decode($specs, true);
    return is_array($decoded) ? $decoded : [];
}

function paragraphs(string $text): string
{
    $parts = preg_split('/\R{2,}/', trim($text));
    $html = '';
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '') {
            $html .= '<p>' . nl2br(e($part)) . '</p>';
        }
    }
    return $html;
}

function format_date(?string $datetime, string $format = 'd M Y, g:i A'): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date($format, $ts) : '—';
}

function order_status_label(string $status): string
{
    $labels = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function payment_status_label(string $status): string
{
    $labels = [
        'unpaid' => 'Unpaid',
        'paid' => 'Paid',
        'refunded' => 'Refunded',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function payment_method_label(string $method): string
{
    $labels = [
        'cod' => 'Cash on delivery',
        'bank_transfer' => 'Bank transfer',
    ];
    return $labels[$method] ?? ucfirst(str_replace('_', ' ', $method));
}

/* --------------------------------------------------------------------------
 * Admin authentication helpers
 * ----------------------------------------------------------------------- */

function require_admin(): void
{
    if (!Auth::check()) {
        flash('error', 'Please sign in to access the admin panel.');
        redirect('/admin/login');
    }
}

function admin_user(): ?array
{
    return Auth::user();
}

/**
 * Top-level categories used in the storefront navigation, footer and filters.
 * Each parent carries a `children` list and a `total_count` (own + children).
 */
function nav_categories(): array
{
    static $tree = null;
    if ($tree !== null) {
        return $tree;
    }

    $tree = [];
    try {
        $rows = db()->query(
            "SELECT c.id, c.parent_id, c.name, c.slug, c.description, c.icon,
                    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
             FROM categories c
             ORDER BY c.id ASC"
        )->fetchAll();
    } catch (Throwable $e) {
        return $tree;
    }

    $parents = [];
    foreach ($rows as $row) {
        if ($row['parent_id'] === null) {
            $row['children'] = [];
            $row['own_count'] = (int) $row['product_count'];
            $row['total_count'] = (int) $row['product_count'];
            $parents[(int) $row['id']] = $row;
        }
    }
    foreach ($rows as $row) {
        $pid = (int) $row['parent_id'];
        if ($pid > 0 && isset($parents[$pid])) {
            $row['children'] = [];
            $row['own_count'] = (int) $row['product_count'];
            $row['total_count'] = (int) $row['product_count'];
            $parents[$pid]['children'][] = $row;
            $parents[$pid]['total_count'] += (int) $row['product_count'];
        }
    }

    $tree = array_values($parents);
    return $tree;
}

/**
 * Flat list of category options ordered parent-first for admin selects and filters.
 * Each item: ['id' => int, 'label' => string, 'depth' => 0|1].
 */
function category_options(): array
{
    try {
        $rows = db()->query('SELECT id, parent_id, name FROM categories ORDER BY id ASC')->fetchAll();
    } catch (Throwable $e) {
        return [];
    }

    $parents = [];
    foreach ($rows as $row) {
        if ($row['parent_id'] === null) {
            $parents[(int) $row['id']] = ['name' => $row['name'], 'children' => []];
        }
    }
    foreach ($rows as $row) {
        $pid = (int) $row['parent_id'];
        if ($pid > 0 && isset($parents[$pid])) {
            $parents[$pid]['children'][] = $row;
        }
    }

    $options = [];
    foreach ($parents as $pid => $parent) {
        $options[] = ['id' => $pid, 'label' => $parent['name'], 'depth' => 0];
        foreach ($parent['children'] as $child) {
            $options[] = ['id' => (int) $child['id'], 'label' => $child['name'], 'depth' => 1];
        }
    }
    return $options;
}

/**
 * Unread contact messages for the admin sidebar badge.
 */
function unread_message_count(): int
{
    try {
        return (int) db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

/* --------------------------------------------------------------------------
 * Inline SVG icon set (Lucide-style, 24px grid, stroke-based)
 * ----------------------------------------------------------------------- */

function icon(string $name, string $class = ''): string
{
    static $icons = null;
    if ($icons === null) {
        $icons = [
            'search' => '<circle cx="11" cy="11" r="7.5"/><path d="m20.5 20.5-4.2-4.2"/>',
            'cart' => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M3 4h2.2l2.4 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21.5 8H6.1"/>',
            'menu' => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
            'close' => '<path d="M6 6l12 12"/><path d="M18 6 6 18"/>',
            'arrow-right' => '<path d="M4 12h16"/><path d="m13 5 7 7-7 7"/>',
            'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
            'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
            'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
            'check' => '<path d="M20 6 9 17l-5-5"/>',
            'check-circle' => '<circle cx="12" cy="12" r="9.5"/><path d="m8 12.5 2.7 2.7L16.2 9"/>',
            'shield' => '<path d="M12 22s8-3.6 8-10V5.4L12 2.5 4 5.4V12c0 6.4 8 10 8 10Z"/><path d="m9 12 2.2 2.2L15.2 10"/>',
            'truck' => '<path d="M14 17V6a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h2"/><path d="M9 17h6"/><path d="M19 17h2a1 1 0 0 0 1-1v-3.5a1 1 0 0 0-.2-.6l-3.3-4.2a1 1 0 0 0-.8-.4H14"/><circle cx="17" cy="17.5" r="2"/><circle cx="7" cy="17.5" r="2"/>',
            'tag' => '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4Z"/><circle cx="7.5" cy="7.5" r="1"/>',
            'headset' => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="2" y="13" width="5" height="7" rx="2"/><rect x="17" y="13" width="5" height="7" rx="2"/><path d="M20 20v1a2 2 0 0 1-2 2h-4"/>',
            'plus' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
            'minus' => '<path d="M5 12h14"/>',
            'trash' => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/>',
            'lock' => '<rect x="4" y="10.5" width="16" height="10.5" rx="2.5"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/>',
            'phone' => '<path d="M21.5 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 1.6 4.2 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L7.6 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>',
            'mail' => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 7 8.2 5.7a1.5 1.5 0 0 0 1.6 0L21 7"/>',
            'pin' => '<path d="M20 10c0 5-5.5 10.2-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20.2 4 15 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/>',
            'clock' => '<circle cx="12" cy="12" r="9.5"/><path d="M12 7v5.2l3.4 2"/>',
            'chat' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M8.5 10h7"/><path d="M8.5 14h4.5"/>',
            'door' => '<path d="M13 4h3a2 2 0 0 1 2 2v14"/><path d="M2 20h3"/><path d="M13 20h9"/><path d="M10 12v.01"/><path d="M13 4.6v16.1a1 1 0 0 1-1.2 1L5 20V5.6a1 1 0 0 1 .8-1l6-1.7a1 1 0 0 1 1.2 1Z"/>',
            'droplet' => '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7Z"/>',
            'bolt' => '<path d="M13 2 4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5Z"/>',
            'tile' => '<rect x="3" y="3" width="18" height="18" rx="2.5"/><path d="M3 12h18"/><path d="M12 3v18"/>',
            'box' => '<path d="M21 8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7.3 8.7 5 8.7-5"/><path d="M12 22V12.3"/><path d="m7.5 4.5 9 5.2"/>',
            'dashboard' => '<rect x="3" y="3" width="7.5" height="9" rx="1.8"/><rect x="13.5" y="3" width="7.5" height="5.5" rx="1.8"/><rect x="13.5" y="11.5" width="7.5" height="9.5" rx="1.8"/><rect x="3" y="15" width="7.5" height="6" rx="1.8"/>',
            'package' => '<path d="M16.5 9.4 7.5 4.2"/><path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="M3.3 7.3 12 12.3l8.7-5"/><path d="M12 22.3V12.3"/>',
            'orders' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>',
            'settings' => '<path d="M4 6h9"/><path d="M17 6h3"/><circle cx="15" cy="6" r="2"/><path d="M4 12h3"/><path d="M11 12h9"/><circle cx="9" cy="12" r="2"/><path d="M4 18h11"/><path d="M19 18h1"/><circle cx="17" cy="18" r="2"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
            'user' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'filter' => '<path d="M4 6h16"/><path d="M7 12h10"/><path d="M10 18h4"/>',
            'alert' => '<path d="M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            'bank' => '<path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="m12 2 9 5H3Z"/>',
            'cash' => '<rect x="2" y="6" width="20" height="12" rx="2.5"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>',
            'upload' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/>',
            'external' => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
            'home' => '<path d="m3 10 9-7 9 7"/><path d="M5 9v11a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9"/>',
            'info' => '<circle cx="12" cy="12" r="9.5"/><path d="M12 11v6"/><path d="M12 7.5h.01"/>',
            'card' => '<rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M6 15h3"/>',
            'rotate' => '<path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/>',
            'sparkle' => '<path d="m12 3 1.7 4.8L18.5 9.5l-4.8 1.7L12 16l-1.7-4.8L5.5 9.5l4.8-1.7Z"/><path d="m19 15 .7 2 2 .7-2 .7-.7 2-.7-2-2-.7 2-.7Z"/>',
            'star' => '<path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4 6.1 20.5l1.2-6.5L2.5 9.4l6.6-.9Z"/>',
            'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'list' => '<path d="M8 6h13"/><path d="M8 12h13"/><path d="M8 18h13"/><path d="M3 6h.01"/><path d="M3 12h.01"/><path d="M3 18h.01"/>',
            'cabinet' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 3v18"/><path d="M8.5 10v2.5"/><path d="M15.5 10v2.5"/>',
            'tape' => '<circle cx="10.5" cy="10.5" r="7.5"/><circle cx="10.5" cy="10.5" r="3.5"/><path d="M15.8 15.8 21 21"/><path d="M10.5 17v.01"/>',
            'bath' => '<path d="M4 12V6.5A2.5 2.5 0 0 1 6.5 4"/><path d="M2 12h20v3.5a4.5 4.5 0 0 1-4.5 4.5h-11A4.5 4.5 0 0 1 2 15.5V12Z"/><path d="M6.5 20 5.5 22"/><path d="M17.5 20l1 2"/>',
            'pipe' => '<path d="M4 8h9a4 4 0 0 1 4 4v4"/><rect x="1.5" y="5" width="4" height="6" rx="1.2"/><rect x="14" y="15.5" width="6" height="4" rx="1.2"/><path d="M8 11v.01"/>',
            'screw' => '<path d="m14 3 7 7"/><path d="m10.5 6.5 7 7"/><path d="M13 10 4 19"/><path d="m6 15 3 3"/><path d="m4 19 1 1"/>',
            'inbox' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1Z"/>',
            'target' => '<circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="12" r="5.5"/><circle cx="12" cy="12" r="1.5"/>',
        ];
    }

    $paths = $icons[$name] ?? $icons['box'];
    $classAttr = $class !== '' ? ' ' . e($class) : '';
    return '<svg class="icon' . $classAttr . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}
