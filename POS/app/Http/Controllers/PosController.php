<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\PosService;
use App\Services\ProductService;

class PosController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $productService = new ProductService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('pos/index', [
            'title' => 'Point of Sale',
            'products' => $productService->all($businessId),
        ]);
    }

    public function checkout(): void
    {
        Auth::requireAuth();
        $this->validateCsrf();
        $service = new PosService();
        $businessId = (int) $_SESSION['business']['id'];
        $userId = (int) $_SESSION['user']['id'];

        [$ok, $message, $saleId] = $service->checkout($businessId, $userId, $_POST);
        flash($ok ? 'success' : 'error', $message);

        if ($ok) {
            redirect('receipt', ['sale_id' => $saleId]);
        }

        redirect('pos');
    }
}
