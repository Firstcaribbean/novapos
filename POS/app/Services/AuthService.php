<?php

namespace App\Services;

class AuthService extends BaseService
{
    public function registerBusiness(array $data, array $files): array
    {
        $required = ['business_name', 'owner_name', 'email', 'phone', 'password', 'address'];
        foreach ($required as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                return [false, 'Please fill in all required registration fields.'];
            }
        }

        $existing = $this->fetch('SELECT id FROM businesses WHERE email = :email LIMIT 1', [
            'email' => strtolower(trim($data['email'])),
        ]);

        if ($existing) {
            return [false, 'A business with that email already exists.'];
        }

        $logo = $this->upload($files['business_logo'] ?? null, 'logos');
        $currency = '₦';
        $pin = $this->generatePin();

        $this->db->beginTransaction();

        $this->execute(
            'INSERT INTO businesses (name, owner_name, email, phone, password_hash, address, logo_path, currency, tax_percentage, receipt_footer, created_at, updated_at)
             VALUES (:name, :owner_name, :email, :phone, :password_hash, :address, :logo_path, :currency, :tax_percentage, :receipt_footer, :created_at, :updated_at)',
            [
                'name' => trim($data['business_name']),
                'owner_name' => trim($data['owner_name']),
                'email' => strtolower(trim($data['email'])),
                'phone' => trim($data['phone']),
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'address' => trim($data['address']),
                'logo_path' => $logo,
                'currency' => $currency,
                'tax_percentage' => 0,
                'receipt_footer' => 'Thank you for your purchase.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $businessId = (int) $this->db->lastInsertId();

        $this->execute(
            'INSERT INTO users (business_id, name, email, phone, role, password_hash, pin_hash, status, created_at, updated_at)
             VALUES (:business_id, :name, :email, :phone, :role, :password_hash, :pin_hash, :status, :created_at, :updated_at)',
            [
                'business_id' => $businessId,
                'name' => trim($data['owner_name']),
                'email' => strtolower(trim($data['email'])),
                'phone' => trim($data['phone']),
                'role' => 'admin',
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'pin_hash' => password_hash($pin, PASSWORD_DEFAULT),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $adminId = (int) $this->db->lastInsertId();

        $this->execute(
            'INSERT INTO settings (business_id, currency, receipt_footer, tax_percentage, created_at, updated_at)
             VALUES (:business_id, :currency, :receipt_footer, :tax_percentage, :created_at, :updated_at)',
            [
                'business_id' => $businessId,
                'currency' => $currency,
                'receipt_footer' => 'Thank you for your purchase.',
                'tax_percentage' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->logActivity($businessId, $adminId, 'business.registered', 'Business account created');
        $this->db->commit();

        return [true, 'Business registered successfully. Default staff PIN seed: ' . $pin];
    }

    public function attemptAdminLogin(string $email, string $password): ?array
    {
        $user = $this->fetch(
            'SELECT u.*, b.name AS business_name, b.logo_path, b.currency, b.address, b.tax_percentage
             FROM users u
             JOIN businesses b ON b.id = u.business_id
             WHERE u.email = :email AND u.role = :role AND u.status = :status
             LIMIT 1',
            [
                'email' => strtolower(trim($email)),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return [
            'user' => $this->mapUser($user),
            'business' => $this->mapBusiness($user),
        ];
    }

    public function attemptStaffPinLogin(string $businessEmail, string $pin): ?array
    {
        $users = $this->fetchAll(
            'SELECT u.*, b.name AS business_name, b.logo_path, b.currency, b.address, b.tax_percentage
             FROM users u
             JOIN businesses b ON b.id = u.business_id
             WHERE b.email = :business_email AND u.role = :role AND u.status = :status',
            [
                'business_email' => strtolower(trim($businessEmail)),
                'role' => 'cashier',
                'status' => 'active',
            ]
        );

        foreach ($users as $user) {
            if (password_verify($pin, $user['pin_hash'])) {
                return [
                    'user' => $this->mapUser($user),
                    'business' => $this->mapBusiness($user),
                ];
            }
        }

        return null;
    }

    public function users(int $businessId): array
    {
        return $this->fetchAll(
            'SELECT id, name, email, phone, role, status, created_at FROM users WHERE business_id = :business_id ORDER BY created_at DESC',
            ['business_id' => $businessId]
        );
    }

    public function createStaff(int $businessId, int $adminId, array $data): array
    {
        if (empty($data['name']) || empty($data['email']) || empty($data['phone'])) {
            return [false, 'Name, email, and phone are required for staff accounts.'];
        }

        $pin = $this->generatePin();
        $this->execute(
            'INSERT INTO users (business_id, name, email, phone, role, password_hash, pin_hash, status, created_at, updated_at)
             VALUES (:business_id, :name, :email, :phone, :role, :password_hash, :pin_hash, :status, :created_at, :updated_at)',
            [
                'business_id' => $businessId,
                'name' => trim($data['name']),
                'email' => strtolower(trim($data['email'])),
                'phone' => trim($data['phone']),
                'role' => 'cashier',
                'password_hash' => null,
                'pin_hash' => password_hash($pin, PASSWORD_DEFAULT),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->logActivity($businessId, $adminId, 'staff.created', 'Created staff account for ' . trim($data['name']));
        return [true, 'Staff created successfully. Generated PIN: ' . $pin];
    }

    public function resetPin(int $businessId, int $userId): array
    {
        $user = $this->fetch('SELECT id, name FROM users WHERE id = :id AND business_id = :business_id', [
            'id' => $userId,
            'business_id' => $businessId,
        ]);

        if (!$user) {
            return [false, 'Staff account not found.'];
        }

        $pin = $this->generatePin();
        $this->execute('UPDATE users SET pin_hash = :pin_hash, updated_at = :updated_at WHERE id = :id', [
            'pin_hash' => password_hash($pin, PASSWORD_DEFAULT),
            'updated_at' => now(),
            'id' => $userId,
        ]);

        return [true, 'PIN reset successfully for ' . $user['name'] . '. New PIN: ' . $pin];
    }

    public function logActivity(int $businessId, ?int $userId, string $action, string $description): void
    {
        $this->execute(
            'INSERT INTO activity_logs (business_id, user_id, action, description, ip_address, created_at)
             VALUES (:business_id, :user_id, :action, :description, :ip_address, :created_at)',
            [
                'business_id' => $businessId,
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                'created_at' => now(),
            ]
        );
    }

    private function generatePin(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    private function mapUser(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'business_id' => (int) $row['business_id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'role' => $row['role'],
        ];
    }

    private function mapBusiness(array $row): array
    {
        return [
            'id' => (int) $row['business_id'],
            'name' => $row['business_name'],
            'logo_path' => $row['logo_path'],
            'currency' => $row['currency'] ?? '₦',
            'address' => $row['address'] ?? '',
            'tax_percentage' => (float) ($row['tax_percentage'] ?? 0),
        ];
    }
}
