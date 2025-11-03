<?php

namespace Tests\Feature;

use Tests\TestCase;

class CheckoutControllerTest extends TestCase
{
    public function test_checkout_with_pix_payment(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Fone Bluetooth', 'valor' => 100.00, 'quantidade' => 2],
                ['nome' => 'Mouse Gamer', 'valor' => 150.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'valor_total',
            ]);

        $expectedTotal = (100.00 * 2 + 150.00 * 1) * 0.90;
        $response->assertJson([
            'valor_total' => round($expectedTotal, 2),
        ]);
    }

    public function test_checkout_with_credit_card_single_installment(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto Teste', 'valor' => 1000.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'CARTAO_CREDITO',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'valor_total',
            ]);

        $expectedTotal = 1000.00 * 0.90;
        $response->assertJson([
            'valor_total' => round($expectedTotal, 2),
        ]);
    }

    public function test_checkout_with_credit_card_multiple_installments(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto Teste', 'valor' => 1000.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'CARTAO_CREDITO',
            'parcelas' => 3,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'valor_total',
            ]);

        $expectedTotal = 1000.00 * pow(1.01, 3);
        $response->assertJson([
            'valor_total' => round($expectedTotal, 2),
        ]);
    }

    public function test_checkout_validates_required_fields(): void
    {
        $response = $this->postJson('/api/checkout/calculate', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos', 'metodo_pagamento', 'parcelas']);
    }

    public function test_checkout_validates_produtos_is_array(): void
    {
        $payload = [
            'produtos' => 'not_an_array',
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos']);
    }

    public function test_checkout_validates_produtos_has_min_one_item(): void
    {
        $payload = [
            'produtos' => [],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos']);
    }

    public function test_checkout_validates_produto_fields(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => 100.00],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos.0.quantidade']);
    }

    public function test_checkout_validates_produto_valor_is_numeric(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => 'not_numeric', 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos.0.valor']);
    }

    public function test_checkout_validates_produto_valor_is_positive(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => -10.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['produtos.0.valor']);
    }

    public function test_checkout_validates_metodo_pagamento_values(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => 100.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'INVALID',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['metodo_pagamento']);
    }

    public function test_checkout_validates_parcelas_range(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => 100.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 13,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parcelas']);
    }

    public function test_checkout_validates_parcelas_minimum(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto', 'valor' => 100.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 0,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parcelas']);
    }

    public function test_checkout_calculates_correct_total_with_multiple_products(): void
    {
        $payload = [
            'produtos' => [
                ['nome' => 'Produto A', 'valor' => 50.00, 'quantidade' => 3],
                ['nome' => 'Produto B', 'valor' => 75.50, 'quantidade' => 2],
                ['nome' => 'Produto C', 'valor' => 100.00, 'quantidade' => 1],
            ],
            'metodo_pagamento' => 'PIX',
            'parcelas' => 1,
        ];

        $response = $this->postJson('/api/checkout/calculate', $payload);

        $response->assertStatus(200);

        $expectedSubtotal = (50.00 * 3) + (75.50 * 2) + (100.00 * 1);
        $expectedTotal = $expectedSubtotal * 0.90;

        $response->assertJson([
            'valor_total' => round($expectedTotal, 2),
        ]);
    }
}
