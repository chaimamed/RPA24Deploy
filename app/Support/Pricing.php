<?php

namespace App\Support;

class Pricing
{
    // Prorate a monthly price for N days using a 30-day month standard.
    public static function prorateForDays(int $monthlyPriceDzd, int $days, string $round = 'round'): int
    {
        $raw = ($monthlyPriceDzd * $days) / 30;

        return match ($round) {
            'ceil'  => (int) ceil($raw),
            'floor' => (int) floor($raw),
            default => (int) round($raw, 0, PHP_ROUND_HALF_UP),
        };
    }
}