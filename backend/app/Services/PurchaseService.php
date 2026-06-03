<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\Purchase;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\PurchaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(
        private readonly PurchaseRepositoryInterface $purchaseRepository,
        private readonly ProductRepositoryInterface  $productRepository,
    ) {}

    public function listAll(): Collection
    {
        return $this->purchaseRepository->findAll();
    }

    public function register(array $validated): Purchase
    {
        return DB::transaction(function () use ($validated): Purchase {
            $total    = $this->calculateTotal($validated['produtos']);
            $purchase = $this->purchaseRepository->create([
                'fornecedor' => $validated['fornecedor'],
                'total'      => $total,
            ]);

            foreach ($validated['produtos'] as $item) {
                $product = $this->productRepository->findByIdOrFail((int) $item['id']);

                $this->applyStockEntry($product, (int) $item['quantidade'], (float) $item['preco_unitario']);

                $this->purchaseRepository->createItem($purchase, [
                    'product_id'     => $product->id,
                    'quantidade'     => $item['quantidade'],
                    'preco_unitario' => $item['preco_unitario'],
                ]);
            }

            return $this->purchaseRepository->findById($purchase->id);
        });
    }

    private function applyStockEntry(Product $product, int $qty, float $unitCost): void
    {
        $product->recalculateAverageCost($qty, $unitCost);
        $product->save();
    }

    private function calculateTotal(array $items): float
    {
        return array_reduce(
            $items,
            fn(float $carry, array $item): float => $carry + ($item['quantidade'] * $item['preco_unitario']),
            0.0
        );
    }
}
