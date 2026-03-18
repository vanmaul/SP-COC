<?php

use App\Helpers\NumberHelper;
use App\Helpers\DateHelper;
use App\Helpers\PdfHelper;

if (!function_exists('format_number')) {
    function format_number($number, int $decimals = 0): string
    {
        return NumberHelper::format($number, $decimals);
    }
}

if (!function_exists('format_currency')) {
    function format_currency($amount, bool $withSymbol = true): string
    {
        return NumberHelper::currency($amount, $withSymbol);
    }
}

if (!function_exists('number_to_words')) {
    function number_to_words(int $number): string
    {
        return NumberHelper::toWords($number);
    }
}

if (!function_exists('format_date')) {
    function format_date($date, string $format = 'd F Y'): string
    {
        return DateHelper::toIndonesian($date, $format);
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($datetime): string
    {
        return DateHelper::toIndonesianDateTime($datetime);
    }
}

if (!function_exists('relative_time')) {
    function relative_time($date): string
    {
        return DateHelper::toRelative($date);
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $color = config("ocms.status_colors.{$status}", 'secondary');
        $text = config("ocms.status.{$status}", $status);
        
        return "<span class=\"badge bg-{$color}\">{$text}</span>";
    }
}

if (!function_exists('user_avatar')) {
    function user_avatar($user, int $size = 40): string
    {
        $initial = strtoupper(substr($user->name, 0, 1));
        $colors = ['primary', 'success', 'info', 'warning', 'danger'];
        $color = $colors[$user->id % count($colors)];
        
        return "<div class=\"bg-{$color} text-white rounded-circle d-flex align-items-center justify-content-center\" style=\"width: {$size}px; height: {$size}px;\">
                    <span class=\"fw-bold\">{$initial}</span>
                </div>";
    }
}

if (!function_exists('flash_message')) {
    function flash_message(string $type, string $message): void
    {
        session()->flash($type, $message);
    }
}

if (!function_exists('active_menu')) {
    function active_menu(string $route, string $class = 'active'): string
    {
        return request()->routeIs($route) ? $class : '';
    }
}

if (!function_exists('generate_pdf')) {
    function generate_pdf(string $view, array $data, string $filename, array $options = [])
    {
        return PdfHelper::generate($view, $data, $filename, $options);
    }
}
