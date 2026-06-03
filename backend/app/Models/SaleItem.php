<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantidade',
        'preco_unitario',
        'custo_medio_snapshot',
    ];

    protected $casts = [
        'quantidade'           => 'integer',
        'preco_unitario'       => 'float',
        'custo_medio_snapshot' => 'float',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotal(): float
    {
        return $this->quantidade * $this->preco_unitario;
    }

    public function getProfit(): float
    {
        return ($this->preco_unitario - $this->custo_medio_snapshot) * $this->quantidade;
    }
}
