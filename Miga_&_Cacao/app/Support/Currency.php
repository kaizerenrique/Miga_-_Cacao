<?php

namespace App\Support;

final class Currency
{
    public static function usd(float $amount): string
    {
        return '$'.number_format($amount, 2, '.', ',');
    }

    public static function bolivars(float $amount): string
    {
        return 'Bs. '.number_format($amount, 2, ',', '.');
    }
}
