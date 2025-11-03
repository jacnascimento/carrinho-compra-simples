<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Repositories\CheckoutRepositoryInterface;
use App\Services\PaymentCalculators\PixCalculator;
use App\Services\PaymentCalculators\CreditCardCalculator;
use InvalidArgumentException;

class CheckoutService
{
    public function __construct(
        private CheckoutRepositoryInterface $repository
    ) {}

    public function calculateTotal(array $data): array
    {
        $normalizedData = $this->normalizeData($data);
        
        $subtotal = $this->calculateSubtotal($normalizedData['products']);
        $calculator = $this->getPaymentCalculator($normalizedData['payment_method']);
        $total = $calculator->calculate($subtotal, $normalizedData['installments']);

        $checkoutResult = [
            'subtotal' => round($subtotal, 2),
            'total' => round($total, 2),
            'payment_method' => $normalizedData['payment_method'],
            'installments' => $normalizedData['installments'],
            'products' => $normalizedData['products'],
        ];

        $this->repository->save($checkoutResult);

        return $checkoutResult;
    }

    private function normalizeData(array $data): array
    {
        // Dados já vêm sanitizados do Request, apenas normalizamos estrutura
        $normalizedProducts = [];
        foreach ($data['produtos'] as $produto) {
            $normalizedProducts[] = [
                'nome' => $produto['nome'],
                'valor' => (float) $produto['valor'],
                'quantidade' => (int) $produto['quantidade'],
            ];
        }

        $paymentMethod = PaymentMethod::fromString($data['metodo_pagamento']);

        return [
            'products' => $normalizedProducts,
            'payment_method' => $paymentMethod->toInternalValue(),
            'installments' => (int) $data['parcelas'],
        ];
    }

    private function calculateSubtotal(array $products): float
    {
        $subtotal = 0;
        
        foreach ($products as $product) {
            $subtotal += $product['valor'] * $product['quantidade'];
        }

        return $subtotal;
    }

    private function getPaymentCalculator(string $paymentMethod): PaymentCalculatorInterface
    {
        return match ($paymentMethod) {
            'pix' => new PixCalculator(),
            'credit_card' => new CreditCardCalculator(),
            default => throw new InvalidArgumentException("Método de pagamento '{$paymentMethod}' não é suportado"),
        };
    }
}

