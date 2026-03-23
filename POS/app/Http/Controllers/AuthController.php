<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function register(): void
    {
        $service = new AuthService();

        if (request_method() === 'POST') {
            $this->validateCsrf();
            $this->rememberInput();
            [$ok, $message] = $service->registerBusiness($_POST, $_FILES);

            if ($ok) {
                flash('success', $message);
                redirect('login');
            }

            flash('error', $message);
        }

        $this->render('auth/register', ['title' => 'Register Business'], 'auth');
    }

    public function login(): void
    {
        $service = new AuthService();

        if (request_method() === 'POST') {
            $this->validateCsrf();
            $this->rememberInput();
            $auth = $service->attemptAdminLogin($_POST['email'] ?? '', $_POST['password'] ?? '');

            if ($auth) {
                Auth::login($auth['user'], $auth['business']);
                redirect('dashboard');
            }

            flash('error', 'Invalid email or password.');
        }

        $this->render('auth/login', ['title' => 'Admin Login'], 'auth');
    }

    public function staffLogin(): void
    {
        $service = new AuthService();

        if (request_method() === 'POST') {
            $this->validateCsrf();
            $this->rememberInput();
            $auth = $service->attemptStaffPinLogin($_POST['business_email'] ?? '', $_POST['pin'] ?? '');

            if ($auth) {
                Auth::login($auth['user'], $auth['business']);
                redirect('pos');
            }

            flash('error', 'Invalid business email or PIN.');
        }

        $this->render('auth/staff-login', ['title' => 'Staff PIN Login'], 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
