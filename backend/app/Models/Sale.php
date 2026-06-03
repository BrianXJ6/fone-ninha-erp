<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SaleStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente',
        'total',
        'lucro',
        'status',
    ];

    protected $casts = [
        'total'  => 'float',
        'lucro'  => 'float',
        'status' => SaleStatusEnum::class,
    ];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isActive(): bool
    {
        return $this->status === SaleStatusEnum::ACTIVE;
    }

    public function isCancelled(): bool
    {
        return $this->status === SaleStatusEnum::CANCELLED;
    }
}
