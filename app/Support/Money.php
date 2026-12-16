<?php

namespace App\Support;

final class Money
{
    public static function format(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public static function number(int $amount): string
    {
        return number_format($amount, 0, ',', '.');
    }
}
