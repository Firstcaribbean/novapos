<?php

namespace App\Services;

class PosService extends BaseService
{
    public function checkout(int $businessId, int $userId, array $data): array
    {
        $items = json_decode($data['cart_payload'] ?? '[]', true);
        if (!$items) {
            return [false, 'Cart is empty.', null];
        }

        $discount = (float) ($data['discount'] ?? 0);
        $paymentMethod = $data['payment_method'] ?? 'Cash';
        $subtotal = 0;
        $costTotal = 0;

        $this->db->beginTransaction();

        foreach ($items as $item) {
            $product = $this->fetch('SELECT * FROM products WHERE id = :id AND business_id = :business_id FOR UPDATE', [
                'id' => (int) $item['id'],
                'business_id' => $businessId,
            ]);

            if (!$product) {
                $this->db->rollBack();
                return [false, 'One or more products were not found.', null];
            }

            if ((int) $product['stock_quantity'] < (int) $item['quantity']) {
                $this->db->rollBack();
                return [false, 'Insufficient stock for ' . $product['name'] . '.', null];
            }

            $subtotal += (float) $product['selling_price'] * (int) $item['quantity'];
            $costTotal += (float) $product['cost_price'] * (int) $item['quantity'];
        }

        $taxPercentage = (float) ($_SESSION['business']['tax_percentage'] ?? 0);
        $taxAmount = max(0, ($subtotal - $discount) * ($taxPercentage / 100));
        $total = max(0, $subtotal - $discount + $taxAmount);

        $this->execute(
            'INSERT INTO sales (business_id, user_id, transaction_id, subtotal, discount_amount, tax_amount, total_amount, payment_method, created_at, updated_at)
             VALUES (:business_id, :user_id, :transaction_id, :subtotal, :discount_amount, :tax_amount, :total_amount, :payment_method, :created_at, :updated_at)',
            [
                'business_id' => $businessId,
                'user_id' => $userId,
                'transaction_id' => 'TXN-' . strtoupper(bin2hex(random_bytes(4))),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $saleId = (int) $this->db->lastInsertId();

        foreach ($items as $item) {
            $product = $this->fetch('SELECT * FROM products WHERE id = :id AND business_id = :business_id FOR UPDATE', [
                'id' => (int) $item['id'],
                'business_id' => $businessId,
            ]);

            $quantity = (int) $item['quantity'];
            $lineTotal = (float) $product['selling_price'] * $quantity;
            $newStock = (int) $product['stock_quantity'] - $quantity;

            $this->execute(
                'INSERT INTO sale_items (business_id, sale_id, product_id, product_name, quantity, unit_price, line_total, created_at)
                 VALUES (:business_id, :sale_id, :product_id, :product_name, :quantity, :unit_price, :line_total, :created_at)',
                [
                    'business_id' => $businessId,
                    'sale_id' => $saleId,
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'quantity' => $quantity,
                    'unit_price' => $product['selling_price'],
                    'line_total' => $lineTotal,
                    'created_at' => now(),
                ]
            );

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
                    'change_type' => 'sale',
                    'quantity' => $quantity,
                    'note' => 'Stock reduced from POS sale',
                    'created_by' => $userId,
                    'created_at' => now(),
                ]
            );
        }

        $profit = $total - $costTotal;
        $this->execute(
            'INSERT INTO reports (business_id, report_type, report_date, amount, metadata, created_at)
             VALUES (:business_id, :report_type, :report_date, :amount, :metadata, :created_at)',
            [
                'business_id' => $businessId,
                'report_type' => 'profit',
                'report_date' => date('Y-m-d'),
                'amount' => $profit,
                'metadata' => json_encode(['sale_id' => $saleId]),
                'created_at' => now(),
            ]
        );

        $this->db->commit();
        return [true, 'Checkout completed successfully.', $saleId];
    }

    public function salesHistory(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT s.*, u.name AS cashier_name
             FROM sales s
             LEFT JOIN users u ON u.id = s.user_id
             WHERE s.business_id = :business_id
             ORDER BY s.created_at DESC',
            ['business_id' => $businessId]
        );
    }

    public function receipt(int $businessId, int $saleId): ?array
    {
        $sale = $this->fetch(
            'SELECT s.*, u.name AS cashier_name, b.name AS business_name, b.logo_path, b.address, st.receipt_footer, st.currency
             FROM sales s
             LEFT JOIN users u ON u.id = s.user_id
             JOIN businesses b ON b.id = s.business_id
             LEFT JOIN settings st ON st.business_id = s.business_id
             WHERE s.business_id = :business_id AND s.id = :sale_id',
            [
                'business_id' => $businessId,
                'sale_id' => $saleId,
            ]
        );

        if (!$sale) {
            return null;
        }

        $sale['items'] = $this->fetchAll(
            'SELECT * FROM sale_items WHERE business_id = :business_id AND sale_id = :sale_id',
            [
                'business_id' => $businessId,
                'sale_id' => $saleId,
            ]
        );

        return $sale;
    }
}
