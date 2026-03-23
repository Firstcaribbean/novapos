<?php

namespace App\Http\Controllers;

use App\Core\Auth;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $service = new ProductService();
        $businessId = (int) $_SESSION['business']['id'];

        $this->render('products/index', [
            'title' => 'Products',
            'products' => $service->all($businessId),
            'categories' => $service->categories($businessId),
        ]);
    }

    public function save(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $this->rememberInput();
        $service = new ProductService();
        $businessId = (int) $_SESSION['business']['id'];

        [$ok, $message] = $service->save($businessId, $_POST, $_FILES);
        flash($ok ? 'success' : 'error', $message);
        redirect('products');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin']);
        $this->validateCsrf();
        $service = new ProductService();
        $businessId = (int) $_SESSION['business']['id'];

        $service->delete($businessId, (int) ($_POST['product_id'] ?? 0));
        flash('success', 'Product deleted.');
        redirect('products');
    }
}
