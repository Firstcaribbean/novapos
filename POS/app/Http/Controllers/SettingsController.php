<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\SettingsService;

class SettingsController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $service = new SettingsService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('settings/index', [
            'title' => 'Settings',
            'settings' => $service->get($businessId),
        ]);
    }

    public function save(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new SettingsService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->save($businessId, (int) $_SESSION['user']['id'], $_POST, $_FILES);
        flash($ok ? 'success' : 'error', $message);
        redirect('settings');
    }
}
