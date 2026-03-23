<?php

namespace App\Core;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;

class App
{
    public function run(): void
    {
        date_default_timezone_set(config('app.timezone'));
        Session::start();
        Database::connect();

        $route = $_GET['route'] ?? (Auth::check() ? 'dashboard' : 'login');
        $routes = $this->routes();

        if (!isset($routes[$route])) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        [$controller, $method] = $routes[$route];
        (new $controller())->{$method}();
        unset($_SESSION['_old']);
    }

    private function routes(): array
    {
        return [
            'register' => [AuthController::class, 'register'],
            'login' => [AuthController::class, 'login'],
            'staff-login' => [AuthController::class, 'staffLogin'],
            'logout' => [AuthController::class, 'logout'],
            'dashboard' => [DashboardController::class, 'index'],
            'pos' => [PosController::class, 'index'],
            'pos.checkout' => [PosController::class, 'checkout'],
            'products' => [ProductController::class, 'index'],
            'products.save' => [ProductController::class, 'save'],
            'products.delete' => [ProductController::class, 'delete'],
            'inventory' => [InventoryController::class, 'index'],
            'inventory.adjust' => [InventoryController::class, 'adjust'],
            'inventory.import' => [InventoryController::class, 'import'],
            'expenses' => [ExpenseController::class, 'index'],
            'expenses.save' => [ExpenseController::class, 'save'],
            'sales' => [SalesController::class, 'index'],
            'receipt' => [SalesController::class, 'receipt'],
            'reports' => [ReportController::class, 'index'],
            'reports.export' => [ReportController::class, 'export'],
            'users' => [UserController::class, 'index'],
            'users.save' => [UserController::class, 'save'],
            'users.reset-pin' => [UserController::class, 'resetPin'],
            'settings' => [SettingsController::class, 'index'],
            'settings.save' => [SettingsController::class, 'save'],
        ];
    }
}
