<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Purchase;
use App\Repositories\Contracts\PurchaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PurchaseRepository implements PurchaseRepositoryInterface
{
    public function findAll(): Collection
    {
        return Purchase::with('items.product')
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Purchase
    {
        return Purchase::with('items.product')->find($id);
    }

    public function create(array $data): Purchase
    {
        return Purchase::create($data);
    }

    public function createItem(Purchase $purchase, array $itemData): void
    {
        $purchase->items()->create($itemData);
    }
}
