<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $service = new DashboardService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $service->getStats($businessId),
            'bestSellers' => $service->bestSellingProducts($businessId),
            'lowStock' => $service->lowStockProducts($businessId),
            'recentSales' => $service->recentSales($businessId),
        ]);
    }
}
