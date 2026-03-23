<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\ReportService;

class ReportController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $service = new ReportService();
        $businessId = (int) $_SESSION['business']['id'];
        $range = $_GET['range'] ?? 'daily';

        $this->render('reports/index', [
            'title' => 'Reports',
            'range' => $range,
            'reports' => $service->summary($businessId, $range),
            'cashierPerformance' => $service->cashierPerformance($businessId),
            'productPerformance' => $service->productPerformance($businessId),
            'expenseSummary' => $service->expenseSummary($businessId),
            'profitSummary' => $service->profitSummary($businessId),
        ]);
    }

    public function export(): void
    {
        Auth::requireRole(['admin']);
        $service = new ReportService();
        $businessId = (int) $_SESSION['business']['id'];
        $range = $_GET['range'] ?? 'daily';
        $format = $_GET['format'] ?? 'excel';

        $service->export($businessId, $range, $format);
    }
}
