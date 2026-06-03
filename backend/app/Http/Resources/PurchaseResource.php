<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Purchase */
class PurchaseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'fornecedor' => $this->fornecedor,
            'total'      => $this->total,
            'itens'      => PurchaseItemResource::collection($this->whenLoaded('items')),
            'criado_em'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
