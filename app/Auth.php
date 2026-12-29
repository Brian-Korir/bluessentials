<?php

final class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $stmt = db()->prepare('SELECT id, name, email, password_hash FROM admin_users WHERE email = ? LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
        return true;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['admin_id']);
    }

    public static function user(): ?array
    {
        static $user = false;
        if ($user !== false) {
            return $user;
        }
        if (!self::check()) {
            return null;
        }

        $stmt = db()->prepare('SELECT id, name, email, created_at FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['admin_id']]);
        $row = $stmt->fetch();

        if (!$row) {
            self::logout();
            return null;
        }

        $user = $row;
        return $user;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        session_regenerate_id(true);
    }

    public static function updatePassword(int $userId, string $newPassword): void
    {
        $stmt = db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
    }
}
