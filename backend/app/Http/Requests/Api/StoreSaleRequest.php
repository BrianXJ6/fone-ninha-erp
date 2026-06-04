<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'cliente'                      => ['required', 'string', 'min:2', 'max:255'],
            'produtos'                     => ['required', 'array', 'min:1'],
            'produtos.*.id'                => ['required', 'integer', 'exists:products,id'],
            'produtos.*.quantidade'        => ['required', 'integer', 'min:1'],
            'produtos.*.preco_unitario'    => ['required', 'numeric', 'gt:0'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'cliente.required'                   => 'O nome do cliente é obrigatório.',
            'produtos.required'                  => 'Ao menos um produto é obrigatório.',
            'produtos.*.id.required'             => 'O ID do produto é obrigatório.',
            'produtos.*.id.exists'               => 'Produto não encontrado.',
            'produtos.*.quantidade.required'     => 'A quantidade é obrigatória.',
            'produtos.*.quantidade.min'          => 'A quantidade deve ser ao menos 1.',
            'produtos.*.preco_unitario.required' => 'O preço unitário é obrigatório.',
            'produtos.*.preco_unitario.gt'       => 'O preço unitário deve ser maior que zero.',
        ];
    }
}
