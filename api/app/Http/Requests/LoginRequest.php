<?php

namespace App\Http\Requests;

use App\Services\DataSanitizer;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Sanitizar email antes da validação
        $this->merge([
            'email' => $this->input('email') ? DataSanitizer::sanitizeEmail($this->input('email')) : null,
            // Senha não é sanitizada para não remover caracteres especiais válidos
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser um endereço válido.',
            'password.required' => 'A senha é obrigatória.',
            'password.string' => 'A senha deve ser um texto.',
        ];
    }
}

