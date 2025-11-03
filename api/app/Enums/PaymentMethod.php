<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case PIX = 'PIX';
    case CARTAO_CREDITO = 'CARTAO_CREDITO';

    public function toInternalValue(): string
    {
        return match ($this) {
            self::PIX => 'pix',
            self::CARTAO_CREDITO => 'credit_card',
        };
    }

    public static function fromString(string $value): self
    {
        return match (strtoupper($value)) {
            'PIX' => self::PIX,
            'CARTAO_CREDITO' => self::CARTAO_CREDITO,
            default => throw new \ValueError("Método de pagamento '{$value}' não é válido"),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

