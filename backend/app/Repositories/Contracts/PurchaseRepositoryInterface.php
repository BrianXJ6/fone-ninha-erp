<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Purchase;
use Illuminate\Database\Eloquent\Collection;

interface PurchaseRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?Purchase;

    public function create(array $data): Purchase;

    public function createItem(Purchase $purchase, array $itemData): void;
}
