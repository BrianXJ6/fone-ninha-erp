<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->productRepository->findAll();
    }

    public function create(array $validated): Product
    {
        return $this->productRepository->create([
            'nome'          => $validated['nome'],
            'preco_venda'   => $validated['preco_venda'],
            'custo_medio'   => 0.0,
            'estoque_atual' => 0,
        ]);
    }
}
