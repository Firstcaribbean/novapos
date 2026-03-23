<?php

namespace App\Services;

class ExpenseService extends BaseService
{
    public function all(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT * FROM expenses WHERE business_id = :business_id ORDER BY expense_date DESC, created_at DESC',
            ['business_id' => $businessId]
        );
    }

    public function save(int $businessId, int $userId, array $data): array
    {
        if (empty($data['name']) || empty($data['amount']) || empty($data['expense_date'])) {
            return [false, 'Expense name, amount, and date are required.'];
        }

        $this->execute(
            'INSERT INTO expenses (business_id, name, amount, expense_date, description, created_by, created_at, updated_at)
             VALUES (:business_id, :name, :amount, :expense_date, :description, :created_by, :created_at, :updated_at)',
            [
                'business_id' => $businessId,
                'name' => trim($data['name']),
                'amount' => (float) $data['amount'],
                'expense_date' => $data['expense_date'],
                'description' => trim($data['description'] ?? ''),
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return [true, 'Expense recorded successfully.'];
    }

    public function summary(int $businessId): array
    {
        return $this->fetch(
            'SELECT COUNT(*) AS total_expenses, COALESCE(SUM(amount), 0) AS total_amount
             FROM expenses WHERE business_id = :business_id',
            ['business_id' => $businessId]
        ) ?? ['total_expenses' => 0, 'total_amount' => 0];
    }
}
