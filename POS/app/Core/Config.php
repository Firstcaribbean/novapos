<?php

namespace App\Core;

class Config
{
    private static array $items = [];

    public static function load(): void
    {
        if (self::$items) {
            return;
        }

        self::$items['app'] = require base_path('config/app.php');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();

        $segments = explode('.', $key);
        $value = self::$items;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }
}
