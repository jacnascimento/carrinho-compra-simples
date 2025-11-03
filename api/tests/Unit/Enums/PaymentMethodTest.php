<?php

namespace Tests\Unit\Enums;

use App\Enums\PaymentMethod;
use PHPUnit\Framework\TestCase;

class PaymentMethodTest extends TestCase
{
    public function test_pix_case_has_correct_value(): void
    {
        $this->assertEquals('PIX', PaymentMethod::PIX->value);
    }

    public function test_cartao_credito_case_has_correct_value(): void
    {
        $this->assertEquals('CARTAO_CREDITO', PaymentMethod::CARTAO_CREDITO->value);
    }

    public function test_to_internal_value_for_pix(): void
    {
        $this->assertEquals('pix', PaymentMethod::PIX->toInternalValue());
    }

    public function test_to_internal_value_for_cartao_credito(): void
    {
        $this->assertEquals('credit_card', PaymentMethod::CARTAO_CREDITO->toInternalValue());
    }

    public function test_from_string_with_pix(): void
    {
        $method = PaymentMethod::fromString('PIX');
        $this->assertEquals(PaymentMethod::PIX, $method);
    }

    public function test_from_string_with_cartao_credito(): void
    {
        $method = PaymentMethod::fromString('CARTAO_CREDITO');
        $this->assertEquals(PaymentMethod::CARTAO_CREDITO, $method);
    }

    public function test_from_string_is_case_insensitive(): void
    {
        $this->assertEquals(PaymentMethod::PIX, PaymentMethod::fromString('pix'));
        $this->assertEquals(PaymentMethod::PIX, PaymentMethod::fromString('Pix'));
        $this->assertEquals(PaymentMethod::CARTAO_CREDITO, PaymentMethod::fromString('cartao_credito'));
    }

    public function test_from_string_throws_exception_for_invalid_value(): void
    {
        $this->expectException(\ValueError::class);
        $this->expectExceptionMessage("Método de pagamento 'INVALID' não é válido");

        PaymentMethod::fromString('INVALID');
    }

    public function test_values_returns_all_enum_values(): void
    {
        $values = PaymentMethod::values();

        $this->assertContains('PIX', $values);
        $this->assertContains('CARTAO_CREDITO', $values);
        $this->assertCount(2, $values);
    }
}
