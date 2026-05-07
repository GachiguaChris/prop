<?php

namespace App\Support;

class MoneyHelper
{
    public static function format(int $amountInCents, string $currency = 'KES'): string
    {
        return $currency . ' ' . number_format($amountInCents / 100, 2);
    }

    public static function toMinorUnits(float $amount): int
    {
        return (int) round($amount * 100);
    }
}
