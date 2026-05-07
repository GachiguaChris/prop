<?php

namespace App\Support;

class DateHelper
{
    public static function daysUntil(\Carbon\Carbon $date): int
    {
        return (int) now()->startOfDay()->diffInDays($date->startOfDay(), false);
    }

    public static function isExpiringSoon(\Carbon\Carbon $date, int $days = 30): bool
    {
        $diff = self::daysUntil($date);
        return $diff >= 0 && $diff <= $days;
    }
}
