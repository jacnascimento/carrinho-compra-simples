<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Services\DataSanitizer;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Sanitizar dados antes da validação
        $this->merge([
            'produtos' => $this->input('produtos') ? DataSanitizer::sanitizeProducts($this->input('produtos')) : null,
            'metodo_pagamento' => $this->input('metodo_pagamento') ? strtoupper(trim($this->input('metodo_pagamento'))) : null,
            'parcelas' => $this->input('parcelas') ? DataSanitizer::sanitizeInteger($this->input('parcelas')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'produtos' => 'required|array|min:1',
            'produtos.*.nome' => 'required|string|max:255',
            'produtos.*.valor' => 'required|numeric|min:0',
            'produtos.*.quantidade' => 'required|integer|min:1',
            'metodo_pagamento' => ['required', 'string', 'in:' . implode(',', PaymentMethod::values())],
            'parcelas' => 'required|integer|min:1|max:12',
        ];
    }

    public function messages(): array
    {
        return [
            'produtos.required' => 'É necessário informar pelo menos um produto.',
            'produtos.array' => 'Os produtos devem ser enviados em formato de array.',
            'produtos.min' => 'É necessário informar pelo menos um produto.',
            'produtos.*.nome.required' => 'O nome do produto é obrigatório.',
            'produtos.*.nome.string' => 'O nome do produto deve ser um texto.',
            'produtos.*.valor.required' => 'O valor do produto é obrigatório.',
            'produtos.*.valor.numeric' => 'O valor do produto deve ser um número.',
            'produtos.*.valor.min' => 'O valor do produto deve ser maior ou igual a zero.',
            'produtos.*.quantidade.required' => 'A quantidade do produto é obrigatória.',
            'produtos.*.quantidade.integer' => 'A quantidade do produto deve ser um número inteiro.',
            'produtos.*.quantidade.min' => 'A quantidade do produto deve ser no mínimo 1.',
            'metodo_pagamento.required' => 'O método de pagamento é obrigatório.',
            'metodo_pagamento.string' => 'O método de pagamento deve ser um texto.',
            'metodo_pagamento.in' => 'O método de pagamento deve ser PIX ou CARTAO_CREDITO.',
            'parcelas.required' => 'O número de parcelas é obrigatório.',
            'parcelas.integer' => 'O número de parcelas deve ser um número inteiro.',
            'parcelas.min' => 'O número de parcelas deve ser no mínimo 1.',
            'parcelas.max' => 'O número de parcelas deve ser no máximo 12.',
        ];
    }
}

