<?php

namespace App\Services;

class InventoryService extends BaseService
{
    public function logs(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT i.*, p.name AS product_name, u.name AS user_name
             FROM inventory i
             JOIN products p ON p.id = i.product_id
             LEFT JOIN users u ON u.id = i.created_by
             WHERE i.business_id = :business_id
             ORDER BY i.created_at DESC
             LIMIT 50',
            ['business_id' => $businessId]
        );
    }

    public function adjust(int $businessId, int $userId, array $data): array
    {
        $productId = (int) ($data['product_id'] ?? 0);
        $quantity = (int) ($data['quantity'] ?? 0);
        $type = $data['change_type'] ?? 'adjustment';
        $note = trim($data['note'] ?? 'Manual adjustment');

        $product = $this->fetch('SELECT * FROM products WHERE id = :id AND business_id = :business_id', [
            'id' => $productId,
            'business_id' => $businessId,
        ]);

        if (!$product) {
            return [false, 'Product not found.'];
        }

        $newStock = $type === 'deduction'
            ? max(0, (int) $product['stock_quantity'] - $quantity)
            : (int) $product['stock_quantity'] + $quantity;

        $this->execute('UPDATE products SET stock_quantity = :stock_quantity, updated_at = :updated_at WHERE id = :id', [
            'stock_quantity' => $newStock,
            'updated_at' => now(),
            'id' => $productId,
        ]);

        $this->execute(
            'INSERT INTO inventory (business_id, product_id, change_type, quantity, note, created_by, created_at)
             VALUES (:business_id, :product_id, :change_type, :quantity, :note, :created_by, :created_at)',
            [
                'business_id' => $businessId,
                'product_id' => $productId,
                'change_type' => $type,
                'quantity' => $quantity,
                'note' => $note,
                'created_by' => $userId,
                'created_at' => now(),
            ]
        );

        return [true, 'Inventory updated successfully.'];
    }

    public function importCsv(int $businessId, int $userId, ?array $file): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [false, 'Please choose a CSV file to import.'];
        }

        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') {
            return [false, 'Only CSV import is enabled by default. Excel-ready import can be added with PhpSpreadsheet.'];
        }

        if (($handle = fopen($file['tmp_name'], 'r')) === false) {
            return [false, 'Unable to open uploaded file.'];
        }

        $header = fgetcsv($handle);
        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $record = array_combine($header, $row);
            if (!$record || empty($record['product_name'])) {
                continue;
            }

            $product = $this->fetch('SELECT id FROM products WHERE business_id = :business_id AND name = :name', [
                'business_id' => $businessId,
                'name' => $record['product_name'],
            ]);

            if ($product) {
                $newStock = (int) $record['stock_quantity'];
                $this->execute('UPDATE products SET stock_quantity = :stock_quantity, updated_at = :updated_at WHERE id = :id', [
                    'stock_quantity' => $newStock,
                    'updated_at' => now(),
                    'id' => $product['id'],
                ]);

                $this->execute(
                    'INSERT INTO inventory (business_id, product_id, change_type, quantity, note, created_by, created_at)
                     VALUES (:business_id, :product_id, :change_type, :quantity, :note, :created_by, :created_at)',
                    [
                        'business_id' => $businessId,
                        'product_id' => $product['id'],
                        'change_type' => 'import',
                        'quantity' => $newStock,
                        'note' => 'Bulk inventory import',
                        'created_by' => $userId,
                        'created_at' => now(),
                    ]
                );
                $count++;
            }
        }

        fclose($handle);
        return [true, "Inventory import completed. Updated {$count} product(s)."];
    }
}
