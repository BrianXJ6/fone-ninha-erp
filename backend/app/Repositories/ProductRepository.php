<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProductRepository implements ProductRepositoryInterface
{
    public function findAll(): Collection
    {
        // Raw SQL to demonstrate versatility alongside Eloquent
        $rows = DB::select(
            'SELECT id, nome, custo_medio, preco_venda, estoque_atual, created_at, updated_at
             FROM products
             ORDER BY nome ASC'
        );

        return Product::hydrate(
            array_map(fn(object $row) => (array) $row, $rows)
        );
    }

    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    public function findByIdOrFail(int $id): Product
    {
        return Product::findOrFail($id);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->fill($data)->save();

        return $product->refresh();
    }
}
