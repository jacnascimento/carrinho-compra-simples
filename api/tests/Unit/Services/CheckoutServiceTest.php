<?php

namespace Tests\Unit\Services;

use App\Repositories\CheckoutRepositoryInterface;
use App\Services\CheckoutService;
use InvalidArgumentException;
use Mockery;
use PHPUnit\Framework\TestCase;

class CheckoutServiceTest extends TestCase
{
    private CheckoutRepositoryInterface $repositoryMock;
    private CheckoutService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repositoryMock = Mockery::mock(CheckoutRepositoryInterface::class);
        $this->service = new CheckoutService($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_calculate_total_with_pix(): void
    {
        $data = [
            'produtos' => [
                ['nome' => 'Produto 1', 'valor' => 100.00, 'quantidade' => 2],
                ['nome' => 'Produto 2', 'valor' => 50.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $expectedSubtotal = 250.00;
        $expectedTotal = 225.00;

        $this->repositoryMock
            ->shouldReceive('save')
            ->once()
            ->with(Mockery::on(function ($arg) use ($expectedSubtotal, $expectedTotal) {
                return abs($arg['subtotal'] - $expectedSubtotal) < 0.01
                    && abs($arg['total'] - $expectedTotal) < 0.01
                    && $arg['payment_method'] === 'pix'
                    && $arg['installments'] === 1;
            }))
            ->andReturn([]);

        $result = $this->service->calculateTotal($data);

        $this->assertEqualsWithDelta($expectedSubtotal, $result['subtotal'], 0.01);
        $this->assertEqualsWithDelta($expectedTotal, $result['total'], 0.01);
        $this->assertEquals('pix', $result['payment_method']);
        $this->assertEquals(1, $result['installments']);
    }

    public function test_calculate_total_with_credit_card_single_installment(): void
    {
        $data = [
            'produtos' => [
                ['nome' => 'Produto 1', 'valor' => 1000.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'CARTAO_CREDITO',
            'parcelas' => 1,
        ];

        $expectedSubtotal = 1000.00;
        $expectedTotal = 900.00;

        $this->repositoryMock
            ->shouldReceive('save')
            ->once()
            ->andReturn([]);

        $result = $this->service->calculateTotal($data);

        $this->assertEqualsWithDelta($expectedSubtotal, $result['subtotal'], 0.01);
        $this->assertEqualsWithDelta($expectedTotal, $result['total'], 0.01);
        $this->assertEquals('credit_card', $result['payment_method']);
    }

    public function test_calculate_total_with_credit_card_multiple_installments(): void
    {
        $data = [
            'produtos' => [
                ['nome' => 'Produto 1', 'valor' => 1000.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'CARTAO_CREDITO',
            'parcelas' => 3,
        ];

        $expectedSubtotal = 1000.00;
        $expectedTotal = 1030.30;

        $this->repositoryMock
            ->shouldReceive('save')
            ->once()
            ->andReturn([]);

        $result = $this->service->calculateTotal($data);

        $this->assertEqualsWithDelta($expectedSubtotal, $result['subtotal'], 0.01);
        $this->assertEqualsWithDelta($expectedTotal, $result['total'], 0.01);
        $this->assertEquals('credit_card', $result['payment_method']);
        $this->assertEquals(3, $result['installments']);
    }

    public function test_calculate_total_preserves_product_data(): void
    {
        $data = [
            'produtos' => [
                ['nome' => 'Fone Bluetooth', 'valor' => 100.00, 'quantidade' => 2],
                ['nome' => 'Mouse Gamer', 'valor' => 150.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $this->repositoryMock
            ->shouldReceive('save')
            ->once()
            ->andReturn([]);

        $result = $this->service->calculateTotal($data);

        $this->assertArrayHasKey('products', $result);
        $this->assertCount(2, $result['products']);
        $this->assertEquals('Fone Bluetooth', $result['products'][0]['nome']);
        $this->assertEquals(100.00, $result['products'][0]['valor']);
        $this->assertEquals(2, $result['products'][0]['quantidade']);
    }
}
