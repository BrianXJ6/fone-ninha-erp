<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?Product;

    public function findByIdOrFail(int $id): Product;

    public function create(array $data): Product;

    public function update(Product $product, array $data): Product;
}
