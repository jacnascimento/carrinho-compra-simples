<?php

namespace App\Services;

interface PaymentCalculatorInterface
{
    public function calculate(float $subtotal, int $installments): float;
}

