<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'preco_venda',
        'custo_medio',
        'estoque_atual',
    ];

    protected $casts = [
        'preco_venda'   => 'float',
        'custo_medio'   => 'float',
        'estoque_atual' => 'integer',
    ];

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function recalculateAverageCost(int $incomingQty, float $incomingUnitCost): void
    {
        $currentStock = $this->estoque_atual;
        $currentCost  = $this->custo_medio;

        $totalValue     = ($currentStock * $currentCost) + ($incomingQty * $incomingUnitCost);
        $totalQty       = $currentStock + $incomingQty;

        $this->custo_medio   = $totalQty > 0 ? $totalValue / $totalQty : $incomingUnitCost;
        $this->estoque_atual = $totalQty;
    }
}
