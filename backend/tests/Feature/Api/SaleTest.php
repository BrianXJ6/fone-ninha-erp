<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\SaleStatusEnum;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // POST /api/vendas
    // -------------------------------------------------------------------------

    public function test_can_register_sale_and_decrease_stock(): void
    {
        $product = Product::factory()->withStock(50, 20.00)->create([
            'preco_venda' => 50.00,
        ]);

        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'João da Silva',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 5, 'preco_unitario' => 50.00],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['cliente' => 'João da Silva'])
            ->assertJsonFragment(['total' => 250.00])
            ->assertJsonFragment(['lucro' => 150.00]); // (50 - 20) * 5 = 150

        $product->refresh();
        $this->assertEquals(45, $product->estoque_atual);
    }

    public function test_sale_correctly_calculates_profit(): void
    {
        $product = Product::factory()->withStock(100, 30.00)->create();

        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'Maria',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 50.00],
            ],
        ]);

        $response->assertCreated();

        $data = $response->json('data');
        // total = 500, lucro = (50 - 30) * 10 = 200
        $this->assertEquals(500.00, $data['total']);
        $this->assertEquals(200.00, $data['lucro']);
    }

    public function test_sale_stores_cost_snapshot(): void
    {
        $product = Product::factory()->withStock(100, 25.00)->create();

        $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 2, 'preco_unitario' => 60.00],
            ],
        ]);

        $this->assertDatabaseHas('sale_items', [
            'product_id'           => $product->id,
            'quantidade'           => 2,
            'preco_unitario'       => 60.00,
            'custo_medio_snapshot' => 25.00,
        ]);
    }

    public function test_cannot_sell_with_insufficient_stock(): void
    {
        $product = Product::factory()->withStock(5, 10.00)->create();

        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 20.00],
            ],
        ]);

        $response->assertUnprocessable();
        $this->assertStringContainsString('Estoque insuficiente', $response->json('message'));

        $product->refresh();
        $this->assertEquals(5, $product->estoque_atual);
    }

    public function test_cannot_register_sale_without_required_fields(): void
    {
        $response = $this->postJson('/api/vendas', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['cliente', 'produtos']);
    }

    public function test_cannot_register_sale_with_nonexistent_product(): void
    {
        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente',
            'produtos' => [
                ['id' => 9999, 'quantidade' => 1, 'preco_unitario' => 50.00],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['produtos.0.id']);
    }

    public function test_cannot_register_sale_with_zero_quantity(): void
    {
        $product = Product::factory()->withStock(10, 10.00)->create();

        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 0, 'preco_unitario' => 50.00],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['produtos.0.quantidade']);
    }

    public function test_can_sell_multiple_products(): void
    {
        $p1 = Product::factory()->withStock(50, 15.00)->create();
        $p2 = Product::factory()->withStock(30, 25.00)->create();

        $response = $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente Multi',
            'produtos' => [
                ['id' => $p1->id, 'quantidade' => 2, 'preco_unitario' => 30.00],
                ['id' => $p2->id, 'quantidade' => 1, 'preco_unitario' => 60.00],
            ],
        ]);

        $response->assertCreated();
        // total = 60 + 60 = 120, lucro = (30-15)*2 + (60-25)*1 = 30 + 35 = 65
        $data = $response->json('data');
        $this->assertEquals(120.00, $data['total']);
        $this->assertEquals(65.00, $data['lucro']);

        $p1->refresh();
        $p2->refresh();
        $this->assertEquals(48, $p1->estoque_atual);
        $this->assertEquals(29, $p2->estoque_atual);
    }

    // -------------------------------------------------------------------------
    // PATCH /api/vendas/{id}/cancelar
    // -------------------------------------------------------------------------

    public function test_can_cancel_active_sale_and_restore_stock(): void
    {
        $product = Product::factory()->withStock(50, 20.00)->create();

        $saleResponse = $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 10, 'preco_unitario' => 40.00],
            ],
        ]);

        $saleId = $saleResponse->json('data.id');
        $product->refresh();
        $this->assertEquals(40, $product->estoque_atual);

        $cancelResponse = $this->patchJson("/api/vendas/{$saleId}/cancelar");

        $cancelResponse->assertOk()
            ->assertJsonFragment(['status' => SaleStatusEnum::CANCELLED->value]);

        $product->refresh();
        $this->assertEquals(50, $product->estoque_atual);
    }

    public function test_cannot_cancel_already_cancelled_sale(): void
    {
        $sale = Sale::factory()->cancelled()->create();

        $response = $this->patchJson("/api/vendas/{$sale->id}/cancelar");

        $response->assertUnprocessable()
            ->assertJsonFragment(['message' => 'Venda já está cancelada.']);
    }

    public function test_cancel_nonexistent_sale_returns_not_found(): void
    {
        $response = $this->patchJson('/api/vendas/99999/cancelar');

        $response->assertNotFound();
    }

    // -------------------------------------------------------------------------
    // GET /api/vendas
    // -------------------------------------------------------------------------

    public function test_can_list_sales(): void
    {
        $product = Product::factory()->withStock(100, 10.00)->create();

        $this->postJson('/api/vendas', [
            'cliente'  => 'Cliente Lista',
            'produtos' => [
                ['id' => $product->id, 'quantidade' => 5, 'preco_unitario' => 25.00],
            ],
        ]);

        $response = $this->getJson('/api/vendas');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'cliente', 'total', 'lucro', 'status', 'itens'],
                ],
            ]);
    }
}
