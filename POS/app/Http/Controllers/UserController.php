<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\AuthService;

class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $service = new AuthService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('users/index', [
            'title' => 'Users',
            'users' => $service->users($businessId),
        ]);
    }

    public function save(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new AuthService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->createStaff($businessId, (int) $_SESSION['user']['id'], $_POST);
        flash($ok ? 'success' : 'error', $message);
        redirect('users');
    }

    public function resetPin(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new AuthService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->resetPin($businessId, (int) $_POST['user_id']);
        flash($ok ? 'success' : 'error', $message);
        redirect('users');
    }
}
