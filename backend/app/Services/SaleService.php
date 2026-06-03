<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\SaleStatusEnum;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\Sale;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\SaleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        private readonly SaleRepositoryInterface    $saleRepository,
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    public function listAll(): Collection
    {
        return $this->saleRepository->findAll();
    }

    public function register(array $validated): Sale
    {
        return DB::transaction(function () use ($validated): Sale {
            $products = $this->loadAndValidateStock($validated['produtos']);
            $total    = 0.0;
            $profit   = 0.0;

            $sale = $this->saleRepository->create([
                'cliente' => $validated['cliente'],
                'total'   => 0.0,
                'lucro'   => 0.0,
                'status'  => SaleStatusEnum::ACTIVE->value,
            ]);

            foreach ($validated['produtos'] as $item) {
                $product    = $products[$item['id']];
                $qty        = (int) $item['quantidade'];
                $unitPrice  = (float) $item['preco_unitario'];
                $costSnap   = $product->custo_medio;

                $this->saleRepository->createItem($sale, [
                    'product_id'           => $product->id,
                    'quantidade'           => $qty,
                    'preco_unitario'       => $unitPrice,
                    'custo_medio_snapshot' => $costSnap,
                ]);

                $this->applyStockExit($product, $qty);

                $total  += $qty * $unitPrice;
                $profit += ($unitPrice - $costSnap) * $qty;
            }

            $this->saleRepository->update($sale, [
                'total' => $total,
                'lucro' => $profit,
            ]);

            return $this->saleRepository->findByIdOrFail($sale->id);
        });
    }

    public function cancel(int $id): Sale
    {
        return DB::transaction(function () use ($id): Sale {
            $sale = $this->saleRepository->findByIdOrFail($id);

            if ($sale->isCancelled()) {
                throw new \LogicException('Venda já está cancelada.');
            }

            foreach ($sale->items as $item) {
                $product = $this->productRepository->findByIdOrFail($item->product_id);
                $product->estoque_atual += $item->quantidade;
                $product->save();
            }

            return $this->saleRepository->update($sale, [
                'status' => SaleStatusEnum::CANCELLED->value,
            ]);
        });
    }

    /** @param array<int, array{id: int, quantidade: int, preco_unitario: float}> $items */
    private function loadAndValidateStock(array $items): array
    {
        $products = [];

        foreach ($items as $item) {
            $product = $this->productRepository->findByIdOrFail((int) $item['id']);

            if ($product->estoque_atual < $item['quantidade']) {
                throw new InsufficientStockException(
                    "Estoque insuficiente para o produto \"{$product->nome}\". "
                    . "Disponível: {$product->estoque_atual}, solicitado: {$item['quantidade']}."
                );
            }

            $products[$item['id']] = $product;
        }

        return $products;
    }

    private function applyStockExit(Product $product, int $qty): void
    {
        $product->estoque_atual -= $qty;
        $product->save();
    }
}
