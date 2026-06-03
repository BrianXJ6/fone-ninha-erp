<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Collection;

interface SaleRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?Sale;

    public function findByIdOrFail(int $id): Sale;

    public function create(array $data): Sale;

    public function createItem(Sale $sale, array $itemData): void;

    public function update(Sale $sale, array $data): Sale;
}
