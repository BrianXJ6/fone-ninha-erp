<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nome'        => ['required', 'string', 'min:3', 'max:255'],
            'preco_venda' => ['required', 'numeric', 'gt:0'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nome.required'        => 'O nome do produto é obrigatório.',
            'nome.min'             => 'O nome deve ter ao menos 3 caracteres.',
            'preco_venda.required' => 'O preço de venda é obrigatório.',
            'preco_venda.gt'       => 'O preço de venda deve ser maior que zero.',
        ];
    }
}
