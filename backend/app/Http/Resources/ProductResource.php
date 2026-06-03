<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'nome'          => $this->nome,
            'preco_venda'   => $this->preco_venda,
            'custo_medio'   => $this->custo_medio,
            'estoque_atual' => $this->estoque_atual,
            'criado_em'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
