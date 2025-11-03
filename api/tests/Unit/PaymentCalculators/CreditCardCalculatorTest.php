<?php

namespace Tests\Unit\PaymentCalculators;

use App\Services\PaymentCalculators\CreditCardCalculator;
use PHPUnit\Framework\TestCase;

class CreditCardCalculatorTest extends TestCase
{
    private CreditCardCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new CreditCardCalculator();
    }

    public function test_calculate_applies_10_percent_discount_for_single_installment(): void
    {
        $subtotal = 1000.00;
        $expected = 900.00;

        $result = $this->calculator->calculate($subtotal, 1);

        $this->assertEquals($expected, $result);
    }

    public function test_calculate_applies_compound_interest_for_two_installments(): void
    {
        $subtotal = 1000.00;
        $expected = 1020.10;

        $result = $this->calculator->calculate($subtotal, 2);

        $this->assertEqualsWithDelta($expected, $result, 0.01);
    }

    public function test_calculate_applies_compound_interest_for_three_installments(): void
    {
        $subtotal = 1000.00;
        $expected = 1030.30;

        $result = $this->calculator->calculate($subtotal, 3);

        $this->assertEqualsWithDelta($expected, $result, 0.01);
    }

    public function test_calculate_applies_compound_interest_for_twelve_installments(): void
    {
        $subtotal = 1000.00;
        $expected = 1126.83;

        $result = $this->calculator->calculate($subtotal, 12);

        $this->assertEqualsWithDelta($expected, $result, 0.01);
    }

    public function test_calculate_with_zero_subtotal(): void
    {
        $result = $this->calculator->calculate(0.00, 1);
        $this->assertEquals(0.00, $result);

        $result = $this->calculator->calculate(0.00, 3);
        $this->assertEquals(0.00, $result);
    }

    public function test_calculate_with_decimal_values(): void
    {
        $subtotal = 123.45;
        
        $result1x = $this->calculator->calculate($subtotal, 1);
        $this->assertEqualsWithDelta(111.105, $result1x, 0.001);

        $result3x = $this->calculator->calculate($subtotal, 3);
        $expected3x = $subtotal * pow(1.01, 3);
        $this->assertEqualsWithDelta($expected3x, $result3x, 0.01);
    }
}
