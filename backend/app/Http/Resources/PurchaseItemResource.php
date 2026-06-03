<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PurchaseItem */
class PurchaseItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'produto'        => new ProductResource($this->whenLoaded('product')),
            'quantidade'     => $this->quantidade,
            'preco_unitario' => $this->preco_unitario,
            'subtotal'       => $this->getSubtotal(),
        ];
    }
}
