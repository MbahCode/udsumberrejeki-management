<?php

namespace App\Helpers;

class NumberHelper
{
    public static function formatRupiah($number, $withPrefix = true): string
    {
        $formatted = number_format($number, 0, ',', '.');

        return $withPrefix ? "Rp {$formatted}" : $formatted;
    }

    public static function formatNumber($number, $decimals = 0): string
    {
        return number_format($number, $decimals, ',', '.');
    }

    public static function parseRupiah(string $formatted): float
    {
        // Remove Rp, spaces, dots
        $cleaned = str_replace(['Rp', ' ', '.'], '', $formatted);
        // Replace comma with dot for decimal
        $cleaned = str_replace(',', '.', $cleaned);

        return (float) $cleaned;
    }
}
