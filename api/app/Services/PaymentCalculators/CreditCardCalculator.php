<?php

namespace App\Services\PaymentCalculators;

use App\Services\PaymentCalculatorInterface;

class CreditCardCalculator implements PaymentCalculatorInterface
{
    private const DISCOUNT_RATE = 0.10;
    private const MONTHLY_COMPOUND_INTEREST = 0.01;

    /**
     * Fórmula de juros compostos: M = P ⋅ (1 + i)^n
     * Onde: M = montante, P = principal, i = taxa (0.01), n = parcelas
     */
    public function calculate(float $subtotal, int $installments): float
    {
        if ($installments === 1) {
            return $subtotal * (1 - self::DISCOUNT_RATE);
        }

        return $subtotal * pow(1 + self::MONTHLY_COMPOUND_INTEREST, $installments);
    }
}

