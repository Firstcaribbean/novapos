<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\ExpenseService;

class ExpenseController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $service = new ExpenseService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('expenses/index', [
            'title' => 'Expenses',
            'expenses' => $service->all($businessId),
            'summary' => $service->summary($businessId),
        ]);
    }

    public function save(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new ExpenseService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->save($businessId, (int) $_SESSION['user']['id'], $_POST);
        flash($ok ? 'success' : 'error', $message);
        redirect('expenses');
    }
}
