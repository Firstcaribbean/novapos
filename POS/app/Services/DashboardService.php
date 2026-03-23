<?php

namespace App\Services;

class DashboardService extends BaseService
{
    public function getStats(int $businessId): array
    {
        $sales = $this->fetch(
            'SELECT
                COALESCE(SUM(CASE WHEN DATE(created_at) = CURDATE() THEN total_amount ELSE 0 END), 0) AS today_sales,
                COALESCE(SUM(CASE WHEN YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1) THEN total_amount ELSE 0 END), 0) AS week_sales,
                COALESCE(SUM(CASE WHEN YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) THEN total_amount ELSE 0 END), 0) AS month_sales,
                COUNT(*) AS transactions
             FROM sales
             WHERE business_id = :business_id',
            ['business_id' => $businessId]
        ) ?? [];

        $products = $this->fetch(
            'SELECT COUNT(*) AS total_products FROM products WHERE business_id = :business_id',
            ['business_id' => $businessId]
        ) ?? ['total_products' => 0];

        return array_merge($sales, $products);
    }

    public function bestSellingProducts(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT p.name, COALESCE(SUM(si.quantity), 0) AS total_quantity
             FROM sale_items si
             JOIN products p ON p.id = si.product_id
             WHERE si.business_id = :business_id
             GROUP BY p.id, p.name
             ORDER BY total_quantity DESC
             LIMIT 5',
            ['business_id' => $businessId]
        );
    }

    public function lowStockProducts(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT * FROM products
             WHERE business_id = :business_id AND stock_quantity <= low_stock_alert
             ORDER BY stock_quantity ASC
             LIMIT 10',
            ['business_id' => $businessId]
        );
    }

    public function recentSales(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT s.transaction_id, s.total_amount, s.payment_method, s.created_at, u.name AS cashier_name
             FROM sales s
             LEFT JOIN users u ON u.id = s.user_id
             WHERE s.business_id = :business_id
             ORDER BY s.created_at DESC
             LIMIT 6',
            ['business_id' => $businessId]
        );
    }
}
