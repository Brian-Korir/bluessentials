<?php

class AdminSettingController
{
    public function index(): void
    {
        require_admin();
        $this->renderSettings(array_merge($this->defaults(), settings()), []);
    }

    public function update(): void
    {
        require_admin();

        $defaults = $this->defaults();
        $values = [];
        foreach ($defaults as $key => $default) {
            $raw = $_POST[$key] ?? '';
            $values[$key] = is_string($raw) ? trim($raw) : '';
        }

        $values['store_whatsapp'] = preg_replace('/[^0-9]/', '', $values['store_whatsapp']);
        $errors = [];

        if ($values['store_name'] === '' || mb_strlen($values['store_name']) > 120) {
            $errors['store_name'] = 'Store name is required (max 120 characters).';
        }
        if (!filter_var($values['store_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['store_email'] = 'Enter a valid store email address.';
        }
        if ($values['currency_code'] === '' || mb_strlen($values['currency_code']) > 10) {
            $errors['currency_code'] = 'Currency code is required (e.g. KES).';
        }
        if ($values['currency_symbol'] === '' || mb_strlen($values['currency_symbol']) > 10) {
            $errors['currency_symbol'] = 'Currency symbol is required (e.g. KSh).';
        }

        foreach (['shipping_flat_rate', 'free_shipping_threshold'] as $numericKey) {
            if ($values[$numericKey] === '' || !is_numeric($values[$numericKey]) || (float) $values[$numericKey] < 0) {
                $errors[$numericKey] = 'Enter a valid amount of zero or more.';
            }
        }
        if ($values['low_stock_threshold'] === '' || filter_var($values['low_stock_threshold'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errors['low_stock_threshold'] = 'Enter a whole number of zero or more.';
        }

        $limits = [
            'store_tagline' => 255,
            'store_phone' => 60,
            'store_phone_alt' => 60,
            'store_whatsapp' => 20,
            'store_address' => 255,
            'store_hours' => 120,
            'announcement' => 255,
            'hero_eyebrow' => 120,
            'hero_title' => 160,
            'hero_subtitle' => 600,
            'bank_name' => 120,
            'bank_account_name' => 160,
            'bank_account_number' => 60,
            'bank_branch' => 120,
            'bank_instructions' => 1000,
        ];
        foreach ($limits as $key => $limit) {
            if (mb_strlen($values[$key]) > $limit) {
                $errors[$key] = 'Please keep this under ' . $limit . ' characters.';
            }
        }

        if (!empty($errors)) {
            http_response_code(422);
            $this->renderSettings($values, $errors);
            return;
        }

        $values['shipping_flat_rate'] = number_format((float) $values['shipping_flat_rate'], 2, '.', '');
        $values['free_shipping_threshold'] = number_format((float) $values['free_shipping_threshold'], 2, '.', '');
        $values['low_stock_threshold'] = (string) (int) $values['low_stock_threshold'];

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
            foreach ($values as $key => $value) {
                $stmt->execute([$key, $value]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        settings(true);
        flash('success', 'Store settings were saved.', 'toast', [
            'label' => 'View store',
            'url' => url('/'),
            'target' => '_blank',
        ]);
        redirect('/admin/settings');
    }

    private function renderSettings(array $values, array $errors): void
    {
        render('admin/settings', [
            'pageTitle' => 'Store settings',
            'adminSection' => 'settings',
            'values' => $values,
            'errors' => $errors,
        ], 'admin');
    }

    private function defaults(): array
    {
        return [
            'store_name' => 'Blue Essentials Ltd',
            'store_tagline' => 'Construction Journey Re-imagined.',
            'store_email' => 'info@blueessentials.co.ke',
            'store_phone' => '+254 712 833 578',
            'store_phone_alt' => '+254 741 444 333',
            'store_whatsapp' => '254712833578',
            'store_address' => 'Crystal Complex, Karuguru Road, Off Eastern Bypass, Nairobi, Kenya',
            'store_hours' => 'Mon – Fri · 8:00 AM – 5:00 PM  ·  Sat · 8:00 AM – 2:00 PM',
            'announcement' => '',
            'currency_code' => 'KES',
            'currency_symbol' => 'KSh',
            'shipping_flat_rate' => '500',
            'free_shipping_threshold' => '15000',
            'low_stock_threshold' => '10',
            'hero_eyebrow' => '',
            'hero_title' => '',
            'hero_subtitle' => '',
            'bank_name' => '',
            'bank_account_name' => '',
            'bank_account_number' => '',
            'bank_branch' => '',
            'bank_instructions' => '',
        ];
    }
}
