<?php

namespace App\Services;

class ProductService extends BaseService
{
    public function all(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.business_id = :business_id
             ORDER BY p.created_at DESC',
            ['business_id' => $businessId]
        );
    }

    public function categories(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT * FROM categories WHERE business_id = :business_id ORDER BY name ASC',
            ['business_id' => $businessId]
        );
    }

    public function save(int $businessId, array $data, array $files): array
    {
        if (empty($data['name']) || empty($data['selling_price'])) {
            return [false, 'Product name and selling price are required.'];
        }

        $categoryId = !empty($data['category_id']) ? (int) $data['category_id'] : null;
        if (!$categoryId && !empty($data['category_name'])) {
            $this->execute(
                'INSERT INTO categories (business_id, name, created_at, updated_at) VALUES (:business_id, :name, :created_at, :updated_at)',
                [
                    'business_id' => $businessId,
                    'name' => trim($data['category_name']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $categoryId = (int) $this->db->lastInsertId();
        }

        $image = $this->upload($files['image'] ?? null, 'products');
        $payload = [
            'business_id' => $businessId,
            'name' => trim($data['name']),
            'image_path' => $image,
            'category_id' => $categoryId,
            'cost_price' => (float) ($data['cost_price'] ?? 0),
            'selling_price' => (float) $data['selling_price'],
            'stock_quantity' => (int) ($data['stock_quantity'] ?? 0),
            'low_stock_alert' => (int) ($data['low_stock_alert'] ?? 0),
            'description' => trim($data['description'] ?? ''),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $this->execute(
            'INSERT INTO products (business_id, name, image_path, category_id, cost_price, selling_price, stock_quantity, low_stock_alert, description, created_at, updated_at)
             VALUES (:business_id, :name, :image_path, :category_id, :cost_price, :selling_price, :stock_quantity, :low_stock_alert, :description, :created_at, :updated_at)',
            $payload
        );

        $productId = (int) $this->db->lastInsertId();
        $this->execute(
            'INSERT INTO inventory (business_id, product_id, change_type, quantity, note, created_by, created_at)
             VALUES (:business_id, :product_id, :change_type, :quantity, :note, :created_by, :created_at)',
            [
                'business_id' => $businessId,
                'product_id' => $productId,
                'change_type' => 'initial',
                'quantity' => (int) ($data['stock_quantity'] ?? 0),
                'note' => 'Initial stock on product creation',
                'created_by' => $_SESSION['user']['id'] ?? null,
                'created_at' => now(),
            ]
        );

        return [true, 'Product added successfully.'];
    }

    public function delete(int $businessId, int $productId): void
    {
        $this->execute('DELETE FROM products WHERE id = :id AND business_id = :business_id', [
            'id' => $productId,
            'business_id' => $businessId,
        ]);
    }
}
