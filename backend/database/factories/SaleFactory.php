<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SaleStatusEnum;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Sale> */
class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        return [
            'cliente' => $this->faker->name(),
            'total'   => $this->faker->randomFloat(2, 50, 2000),
            'lucro'   => $this->faker->randomFloat(2, 10, 500),
            'status'  => SaleStatusEnum::ACTIVE->value,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(['status' => SaleStatusEnum::CANCELLED->value]);
    }
}
