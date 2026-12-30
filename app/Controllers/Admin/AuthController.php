<?php

class AdminAuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }

        $lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);
        render('admin/auth/login', [
            'pageTitle' => 'Admin sign in',
            'lockedSeconds' => max(0, $lockedUntil - time()),
        ], 'auth');
    }

    public function login(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }

        $lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);
        if ($lockedUntil > time()) {
            $minutes = (int) ceil(($lockedUntil - time()) / 60);
            flash('error', 'Too many failed attempts. Please try again in ' . $minutes . ' minute(s).');
            redirect('/admin/login');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            flash('error', 'Please enter both your email and password.');
            redirect('/admin/login');
        }

        if (Auth::attempt($email, $password)) {
            flash('success', 'Welcome back, ' . (string) ($_SESSION['admin_name'] ?? 'Admin') . '.', 'inline');
            redirect('/admin');
        }

        $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($attempts >= 5) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_locked_until'] = time() + 300;
            flash('error', 'Too many failed attempts. Sign-in has been paused for 5 minutes.');
        } else {
            $_SESSION['login_attempts'] = $attempts;
            flash('error', 'Invalid email or password. Please try again.');
        }
        redirect('/admin/login');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'You have been signed out securely.');
        redirect('/admin/login');
    }
}
