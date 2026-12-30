<?php

class AdminAccountController
{
    public function index(): void
    {
        require_admin();
        render('admin/account', [
            'pageTitle' => 'My account',
            'adminSection' => 'account',
            'user' => admin_user(),
            'errors' => [],
        ], 'admin');
    }

    public function update(): void
    {
        require_admin();
        $user = admin_user();

        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        $stmt = db()->prepare('SELECT password_hash FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $user['id']]);
        $hash = (string) $stmt->fetchColumn();

        if ($current === '' || !password_verify($current, $hash)) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (strlen($new) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters long.';
        } elseif (!preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) {
            $errors['new_password'] = 'New password must include at least one letter and one number.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'Choose a password that is different from your current one.';
        }
        if ($confirm !== $new) {
            $errors['confirm_password'] = 'The password confirmation does not match.';
        }

        if (!empty($errors)) {
            http_response_code(422);
            render('admin/account', [
                'pageTitle' => 'My account',
                'adminSection' => 'account',
                'user' => $user,
                'errors' => $errors,
            ], 'admin');
            return;
        }

        Auth::updatePassword((int) $user['id'], $new);
        session_regenerate_id(true);
        flash('success', 'Your password was updated successfully.', 'milestone');
        redirect('/admin/account');
    }
}
