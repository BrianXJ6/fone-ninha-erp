<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Purchase> */
class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        return [
            'fornecedor' => $this->faker->company(),
            'total'      => $this->faker->randomFloat(2, 100, 5000),
        ];
    }
}
