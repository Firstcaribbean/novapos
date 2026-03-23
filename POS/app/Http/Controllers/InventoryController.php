<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\InventoryService;
use App\Services\ProductService;

class InventoryController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $inventoryService = new InventoryService();
        $productService = new ProductService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('inventory/index', [
            'title' => 'Inventory',
            'products' => $productService->all($businessId),
            'logs' => $inventoryService->logs($businessId),
        ]);
    }

    public function adjust(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new InventoryService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->adjust($businessId, (int) $_SESSION['user']['id'], $_POST);
        flash($ok ? 'success' : 'error', $message);
        redirect('inventory');
    }

    public function import(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new InventoryService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->importCsv($businessId, (int) $_SESSION['user']['id'], $_FILES['inventory_file'] ?? null);
        flash($ok ? 'success' : 'error', $message);
        redirect('inventory');
    }
}
