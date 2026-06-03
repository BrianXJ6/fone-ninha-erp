<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Sale */
class SaleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'cliente'   => $this->cliente,
            'total'     => $this->total,
            'lucro'     => $this->lucro,
            'status'    => $this->status->value,
            'itens'     => SaleItemResource::collection($this->whenLoaded('items')),
            'criado_em' => $this->created_at?->toDateTimeString(),
        ];
    }
}
