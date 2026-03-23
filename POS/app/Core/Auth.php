<?php

namespace App\Core;

use App\Services\AuthService;

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            flash('error', 'Please sign in to continue.');
            redirect('login');
        }
    }

    public static function requireRole(array|string $roles): void
    {
        self::requireAuth();
        $roles = (array) $roles;
        $userRole = self::user()['role'] ?? null;

        if (!in_array($userRole, $roles, true)) {
            flash('error', 'You do not have permission to access that page.');
            redirect($userRole === 'cashier' ? 'pos' : 'dashboard');
        }
    }

    public static function login(array $user, array $business): void
    {
        Session::regenerate();
        $_SESSION['user'] = $user;
        $_SESSION['business'] = $business;
        $_SESSION['business_currency'] = $business['currency'] ?? '₦';
        $_SESSION['business']['tax_percentage'] = $business['tax_percentage'] ?? 0;

        (new AuthService())->logActivity(
            (int) $business['id'],
            $user['id'] ? (int) $user['id'] : null,
            'user.login',
            'User signed in'
        );
    }

    public static function logout(): void
    {
        $user = self::user();
        $business = $_SESSION['business'] ?? null;
        if ($user && $business) {
            (new AuthService())->logActivity((int) $business['id'], (int) $user['id'], 'user.logout', 'User signed out');
        }

        Session::destroy();
        redirect('login');
    }
}
