<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    /**
     * Format date to Indonesian format
     */
    public static function toIndonesian($date, string $format = 'd F Y'): string
    {
        if (!$date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        return $carbon->translatedFormat($format);
    }

    /**
     * Format datetime to Indonesian format
     */
    public static function toIndonesianDateTime($datetime): string
    {
        return self::toIndonesian($datetime, 'd F Y H:i');
    }

    /**
     * Get relative time (human readable)
     */
    public static function toRelative($date): string
    {
        if (!$date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        return $carbon->diffForHumans();
    }

    /**
     * Get day name in Indonesian
     */
    public static function getDayName($date): string
    {
        if (!$date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        return $carbon->translatedFormat('l');
    }

    /**
     * Get month name in Indonesian
     */
    public static function getMonthName($date): string
    {
        if (!$date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        return $carbon->translatedFormat('F');
    }

    /**
     * Check if date is weekend
     */
    public static function isWeekend($date): bool
    {
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        return $carbon->isWeekend();
    }

    /**
     * Get working days between two dates
     */
    public static function getWorkingDays($startDate, $endDate): int
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        $workingDays = 0;
        
        while ($start->lte($end)) {
            if (!$start->isWeekend()) {
                $workingDays++;
            }
            $start->addDay();
        }
        
        return $workingDays;
    }
}
