<?php

namespace App\Services;

use App\Core\Database;
use PDO;

abstract class BaseService
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetch(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    protected function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    protected function upload(?array $file, string $folder = 'uploads'): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'bin';
        $filename = uniqid('', true) . '.' . strtolower($extension);
        $targetDirectory = public_path('uploads/' . $folder);

        if (!is_dir($targetDirectory)) {
            mkdir($targetDirectory, 0775, true);
        }

        $target = $targetDirectory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return null;
        }

        return 'uploads/' . $folder . '/' . $filename;
    }
}
