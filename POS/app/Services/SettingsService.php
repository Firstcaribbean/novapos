<?php

namespace App\Services;

class SettingsService extends BaseService
{
    public function get(int $businessId): array
    {
        $settings = $this->fetch('SELECT * FROM settings WHERE business_id = :business_id', [
            'business_id' => $businessId,
        ]);

        $business = $this->fetch('SELECT * FROM businesses WHERE id = :id', ['id' => $businessId]);

        return array_merge($business ?: [], $settings ?: []);
    }

    public function save(int $businessId, int $userId, array $data, array $files): array
    {
        $logo = $this->upload($files['logo'] ?? null, 'logos');
        $business = $this->fetch('SELECT logo_path FROM businesses WHERE id = :id', ['id' => $businessId]);
        $logoPath = $logo ?: ($business['logo_path'] ?? null);

        $this->execute(
            'UPDATE businesses
             SET name = :name, address = :address, phone = :phone, logo_path = :logo_path, currency = :currency, tax_percentage = :tax_percentage,
                 updated_at = :updated_at
             WHERE id = :id',
            [
                'name' => trim($data['business_name']),
                'address' => trim($data['address']),
                'phone' => trim($data['phone']),
                'logo_path' => $logoPath,
                'currency' => trim($data['currency']),
                'tax_percentage' => (float) $data['tax_percentage'],
                'updated_at' => now(),
                'id' => $businessId,
            ]
        );

        $settings = $this->fetch('SELECT id FROM settings WHERE business_id = :business_id', ['business_id' => $businessId]);
        if ($settings) {
            $this->execute(
                'UPDATE settings
                 SET currency = :currency, receipt_footer = :receipt_footer, tax_percentage = :tax_percentage, updated_at = :updated_at
                 WHERE business_id = :business_id',
                [
                    'currency' => trim($data['currency']),
                    'receipt_footer' => trim($data['receipt_footer']),
                    'tax_percentage' => (float) $data['tax_percentage'],
                    'updated_at' => now(),
                    'business_id' => $businessId,
                ]
            );
        }

        $_SESSION['business_currency'] = trim($data['currency']);
        $_SESSION['business']['name'] = trim($data['business_name']);
        $_SESSION['business']['logo_path'] = $logoPath;
        $_SESSION['business']['address'] = trim($data['address']);
        $_SESSION['business']['currency'] = trim($data['currency']);
        $_SESSION['business']['tax_percentage'] = (float) $data['tax_percentage'];

        (new AuthService())->logActivity($businessId, $userId, 'settings.updated', 'Business settings updated');
        return [true, 'Settings updated successfully.'];
    }
}
