<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // POST /api/produtos
    // -------------------------------------------------------------------------

    public function test_can_create_product_with_valid_data(): void
    {
        $payload = [
            'nome'        => 'Notebook Dell',
            'preco_venda' => 3500.00,
        ];

        $response = $this->postJson('/api/produtos', $payload);

        $response->assertCreated()
            ->assertJsonFragment([
                'nome'          => 'Notebook Dell',
                'preco_venda'   => 3500.00,
                'custo_medio'   => 0.0,
                'estoque_atual' => 0,
            ]);

        $this->assertDatabaseHas('products', [
            'nome'        => 'Notebook Dell',
            'preco_venda' => 3500.00,
        ]);
    }

    public function test_cannot_create_product_without_required_fields(): void
    {
        $response = $this->postJson('/api/produtos', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['nome', 'preco_venda']);
    }

    public function test_cannot_create_product_with_name_too_short(): void
    {
        $response = $this->postJson('/api/produtos', [
            'nome'        => 'AB',
            'preco_venda' => 100.00,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['nome']);
    }

    public function test_cannot_create_product_with_negative_price(): void
    {
        $response = $this->postJson('/api/produtos', [
            'nome'        => 'Produto válido',
            'preco_venda' => -10.00,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['preco_venda']);
    }

    public function test_cannot_create_product_with_zero_price(): void
    {
        $response = $this->postJson('/api/produtos', [
            'nome'        => 'Produto válido',
            'preco_venda' => 0,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['preco_venda']);
    }

    // -------------------------------------------------------------------------
    // GET /api/produtos
    // -------------------------------------------------------------------------

    public function test_can_list_products(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/produtos');

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nome', 'preco_venda', 'custo_medio', 'estoque_atual'],
                ],
            ]);
    }

    public function test_list_products_returns_empty_when_no_products(): void
    {
        $response = $this->getJson('/api/produtos');

        $response->assertOk()
            ->assertJsonCount(0, 'data');
    }
}
