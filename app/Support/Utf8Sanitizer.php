<?php

namespace App\Support;

/**
 * Bersihkan string dari byte UTF-8 tidak valid (cegah error JSON di trip planner, dll.).
 */
class Utf8Sanitizer
{
    public static function clean(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $value = (string) $value;

        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'UTF-8//IGNORE', $value);
            if ($converted !== false) {
                $value = $converted;
            }
        }

        if (!mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        return $value;
    }

    public static function cleanArray(array $data): array
    {
        foreach ($data as $key => $item) {
            if (is_string($item)) {
                $data[$key] = self::clean($item);
            } elseif (is_array($item)) {
                $data[$key] = self::cleanArray($item);
            }
        }

        return $data;
    }
}
