<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'nome'          => $this->faker->words(2, true),
            'preco_venda'   => $this->faker->randomFloat(2, 10, 500),
            'custo_medio'   => 0.0,
            'estoque_atual' => 0,
        ];
    }

    public function withStock(int $qty = 100, float $cost = 10.0): static
    {
        return $this->state([
            'estoque_atual' => $qty,
            'custo_medio'   => $cost,
        ]);
    }
}
