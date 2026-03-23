<?php

namespace App\Services;

class ReportService extends BaseService
{
    public function summary(int $businessId, string $range): array
    {
        [$start, $end] = $this->rangeToDates($range);

        return $this->fetch(
            'SELECT
                COUNT(*) AS transactions,
                COALESCE(SUM(total_amount), 0) AS revenue,
                COALESCE(SUM(discount_amount), 0) AS discounts,
                COALESCE(SUM(tax_amount), 0) AS taxes
             FROM sales
             WHERE business_id = :business_id AND DATE(created_at) BETWEEN :start AND :end',
            [
                'business_id' => $businessId,
                'start' => $start,
                'end' => $end,
            ]
        ) ?? [];
    }

    public function cashierPerformance(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT u.name, COUNT(s.id) AS transactions, COALESCE(SUM(s.total_amount), 0) AS total_sales
             FROM users u
             LEFT JOIN sales s ON s.user_id = u.id
             WHERE u.business_id = :business_id
             GROUP BY u.id, u.name
             ORDER BY total_sales DESC',
            ['business_id' => $businessId]
        );
    }

    public function productPerformance(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT product_name, COALESCE(SUM(quantity), 0) AS units_sold, COALESCE(SUM(line_total), 0) AS revenue
             FROM sale_items
             WHERE business_id = :business_id
             GROUP BY product_id, product_name
             ORDER BY units_sold DESC',
            ['business_id' => $businessId]
        );
    }

    public function expenseSummary(int $businessId): array
    {
        return $this->fetch(
            'SELECT COUNT(*) AS entries, COALESCE(SUM(amount), 0) AS total_expenses
             FROM expenses WHERE business_id = :business_id',
            ['business_id' => $businessId]
        ) ?? ['entries' => 0, 'total_expenses' => 0];
    }

    public function profitSummary(int $businessId): array
    {
        $revenue = $this->fetch('SELECT COALESCE(SUM(total_amount), 0) AS revenue FROM sales WHERE business_id = :business_id', [
            'business_id' => $businessId,
        ])['revenue'] ?? 0;

        $expenses = $this->expenseSummary($businessId)['total_expenses'] ?? 0;

        return [
            'revenue' => (float) $revenue,
            'expenses' => (float) $expenses,
            'net_profit' => (float) $revenue - (float) $expenses,
        ];
    }

    public function export(int $businessId, string $range, string $format): void
    {
        $summary = $this->summary($businessId, $range);
        $filename = 'report-' . $range . '-' . date('YmdHis');

        if ($format === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '.pdf"');
            echo "%PDF-1.4\n";
            echo "NovaPOS PDF export placeholder.\n";
            echo json_encode($summary);
            return;
        }

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        echo "Metric\tValue\n";
        foreach ($summary as $key => $value) {
            echo ucfirst(str_replace('_', ' ', $key)) . "\t" . $value . "\n";
        }
    }

    private function rangeToDates(string $range): array
    {
        return match ($range) {
            'weekly' => [date('Y-m-d', strtotime('-6 days')), date('Y-m-d')],
            'monthly' => [date('Y-m-01'), date('Y-m-t')],
            default => [date('Y-m-d'), date('Y-m-d')],
        };
    }
}
