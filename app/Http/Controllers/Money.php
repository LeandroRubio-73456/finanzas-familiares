<?php

namespace App\Http\Controllers;

class Money
{
    public static function cents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function display(?int $cents): string
    {
        return '$'.number_format(($cents ?? 0) / 100, 2, '.', ',');
    }

    public static function input(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
