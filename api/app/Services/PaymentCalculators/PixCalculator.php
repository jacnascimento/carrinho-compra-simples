<?php

namespace App\Services\PaymentCalculators;

use App\Services\PaymentCalculatorInterface;

class PixCalculator implements PaymentCalculatorInterface
{
    private const DISCOUNT_RATE = 0.10;

    public function calculate(float $subtotal, int $installments): float
    {
        return $subtotal * (1 - self::DISCOUNT_RATE);
    }
}

