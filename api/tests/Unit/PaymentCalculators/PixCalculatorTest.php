<?php

namespace Tests\Unit\PaymentCalculators;

use App\Services\PaymentCalculators\PixCalculator;
use PHPUnit\Framework\TestCase;

class PixCalculatorTest extends TestCase
{
    private PixCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PixCalculator();
    }

    public function test_calculate_applies_10_percent_discount(): void
    {
        $subtotal = 1000.00;
        $expected = 900.00;

        $result = $this->calculator->calculate($subtotal, 1);

        $this->assertEquals($expected, $result);
    }

    public function test_calculate_ignores_installments(): void
    {
        $subtotal = 500.00;
        $expected = 450.00;

        $result1 = $this->calculator->calculate($subtotal, 1);
        $result2 = $this->calculator->calculate($subtotal, 12);

        $this->assertEquals($expected, $result1);
        $this->assertEquals($expected, $result2);
        $this->assertEquals($result1, $result2);
    }

    public function test_calculate_with_zero_subtotal(): void
    {
        $result = $this->calculator->calculate(0.00, 1);

        $this->assertEquals(0.00, $result);
    }

    public function test_calculate_with_decimal_values(): void
    {
        $subtotal = 123.45;
        $expected = 111.105;

        $result = $this->calculator->calculate($subtotal, 1);

        $this->assertEqualsWithDelta($expected, $result, 0.0001);
    }
}
