<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Sale;
use App\Repositories\Contracts\SaleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SaleRepository implements SaleRepositoryInterface
{
    public function findAll(): Collection
    {
        // Raw SQL for complex join with aggregated items
        $rows = DB::select(
            'SELECT s.id, s.cliente, s.total, s.lucro, s.status, s.created_at, s.updated_at
             FROM sales s
             ORDER BY s.created_at DESC'
        );

        $sales = Sale::hydrate(
            array_map(fn(object $row) => (array) $row, $rows)
        );

        return $sales->load('items.product');
    }

    public function findById(int $id): ?Sale
    {
        return Sale::with('items.product')->find($id);
    }

    public function findByIdOrFail(int $id): Sale
    {
        return Sale::with('items.product')->findOrFail($id);
    }

    public function create(array $data): Sale
    {
        return Sale::create($data);
    }

    public function createItem(Sale $sale, array $itemData): void
    {
        $sale->items()->create($itemData);
    }

    public function update(Sale $sale, array $data): Sale
    {
        $sale->fill($data)->save();

        return $sale->refresh();
    }
}
