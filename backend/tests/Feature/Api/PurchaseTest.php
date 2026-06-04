<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // POST /api/compras
    // -------------------------------------------------------------------------

    public function test_can_register_purchase_and_update_stock(): void
    {
        $product = Product::factory()->create(['preco_venda' => 100.00]);

        $payload = [
            'fornecedor' => 'Fornecedor ABC',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 50, 'preco_unitario' => 20.00],
            ],
        ];

        $response = $this->postJson('/api/compras', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['fornecedor' => 'Fornecedor ABC'])
            ->assertJsonFragment(['total' => 1000.00]);

        $product->refresh();
        $this->assertEquals(50, $product->estoque_atual);
    }

    public function test_purchase_correctly_calculates_average_cost_on_first_purchase(): void
    {
        $product = Product::factory()->create();

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 30.00],
            ],
        ])->assertCreated();

        $product->refresh();
        $this->assertEquals(30.00, $product->custo_medio);
        $this->assertEquals(10, $product->estoque_atual);
    }

    public function test_purchase_correctly_recalculates_average_cost_on_second_purchase(): void
    {
        $product = Product::factory()->create();

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 20.00],
            ],
        ]);

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor Y',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 40.00],
            ],
        ]);

        $product->refresh();
        // (10 * 20 + 10 * 40) / 20 = 30
        $this->assertEquals(30.00, $product->custo_medio);
        $this->assertEquals(20, $product->estoque_atual);
    }

    public function test_can_purchase_multiple_products_in_single_purchase(): void
    {
        $p1 = Product::factory()->create();
        $p2 = Product::factory()->create();

        $response = $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor Multi',
            'produtos'   => [
                ['id' => $p1->id, 'quantidade' => 5, 'preco_unitario' => 10.00],
                ['id' => $p2->id, 'quantidade' => 3, 'preco_unitario' => 20.00],
            ],
        ]);

        $response->assertCreated();

        $p1->refresh();
        $p2->refresh();
        $this->assertEquals(5, $p1->estoque_atual);
        $this->assertEquals(3, $p2->estoque_atual);
    }

    public function test_cannot_register_purchase_without_required_fields(): void
    {
        $response = $this->postJson('/api/compras', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['fornecedor', 'produtos']);
    }

    public function test_cannot_register_purchase_with_nonexistent_product(): void
    {
        $response = $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos'   => [
                ['id' => 9999, 'quantidade' => 1, 'preco_unitario' => 10.00],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['produtos.0.id']);
    }

    public function test_cannot_register_purchase_with_zero_quantity(): void
    {
        $product = Product::factory()->create();

        $response = $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 0, 'preco_unitario' => 10.00],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['produtos.0.quantidade']);
    }

    // -------------------------------------------------------------------------
    // GET /api/compras
    // -------------------------------------------------------------------------

    public function test_can_list_purchases(): void
    {
        $product = Product::factory()->withStock(100, 10)->create();

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor Lista',
            'produtos'   => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 15.00],
            ],
        ]);

        $response = $this->getJson('/api/compras');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'fornecedor', 'total', 'itens', 'criado_em'],
                ],
            ]);
    }
}
