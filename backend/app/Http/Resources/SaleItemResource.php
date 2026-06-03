<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SaleItem */
class SaleItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'produto'              => new ProductResource($this->whenLoaded('product')),
            'quantidade'           => $this->quantidade,
            'preco_unitario'       => $this->preco_unitario,
            'custo_medio_snapshot' => $this->custo_medio_snapshot,
            'subtotal'             => $this->getSubtotal(),
            'lucro_item'           => $this->getProfit(),
        ];
    }
}
