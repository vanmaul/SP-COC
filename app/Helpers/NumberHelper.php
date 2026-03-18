<?php

namespace App\Helpers;

class NumberHelper
{
    /**
     * Format number dengan separator
     */
    public static function format($number, int $decimals = 0): string
    {
        return number_format($number, $decimals, ',', '.');
    }

    /**
     * Format currency (Rupiah)
     */
    public static function currency($amount, bool $withSymbol = true): string
    {
        $formatted = self::format($amount, 2);
        return $withSymbol ? "Rp {$formatted}" : $formatted;
    }

    /**
     * Convert number to words (Bahasa Indonesia)
     */
    public static function toWords(int $number): string
    {
        $words = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh',
            'sebelas'
        ];

        if ($number < 12) {
            return $words[$number];
        } elseif ($number < 20) {
            return $words[$number - 10] . ' belas';
        } elseif ($number < 100) {
            return $words[floor($number / 10)] . ' puluh ' . $words[$number % 10];
        } elseif ($number < 200) {
            return 'seratus ' . self::toWords($number - 100);
        } elseif ($number < 1000) {
            return $words[floor($number / 100)] . ' ratus ' . self::toWords($number % 100);
        } elseif ($number < 2000) {
            return 'seribu ' . self::toWords($number - 1000);
        } elseif ($number < 1000000) {
            return self::toWords(floor($number / 1000)) . ' ribu ' . self::toWords($number % 1000);
        } elseif ($number < 1000000000) {
            return self::toWords(floor($number / 1000000)) . ' juta ' . self::toWords($number % 1000000);
        }

        return (string) $number;
    }

    /**
     * Format percentage
     */
    public static function percentage(float $value, int $decimals = 2): string
    {
        return number_format($value, $decimals, ',', '.') . '%';
    }
}
