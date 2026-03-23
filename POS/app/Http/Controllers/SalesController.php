<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\PosService;

class SalesController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $service = new PosService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('sales/index', [
            'title' => 'Sales',
            'sales' => $service->salesHistory($businessId),
        ]);
    }

    public function receipt(): void
    {
        Auth::requireAuth();
        $service = new PosService();
        $businessId = (int) $_SESSION['business']['id'];
        $saleId = (int) ($_GET['sale_id'] ?? 0);

        $this->render('sales/receipt', [
            'title' => 'Receipt',
            'receipt' => $service->receipt($businessId, $saleId),
        ], 'auth');
    }
}
