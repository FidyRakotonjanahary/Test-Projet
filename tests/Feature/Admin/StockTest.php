<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_stock_index_page_is_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.stock.index'));

        $response->assertStatus(200);
    }

    public function test_stock_in_movement_increases_quantity(): void
    {
        $product = Product::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($this->user)->post(route('admin.stock.movement', $product), [
            'type' => 'in',
            'quantity' => 5,
            'reason' => 'Arrivage test',
        ]);

        $product->refresh();
        $this->assertEquals(15, $product->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 5
        ]);
        $response->assertSessionHas('success');
    }

    public function test_stock_out_movement_decreases_quantity(): void
    {
        $product = Product::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($this->user)->post(route('admin.stock.movement', $product), [
            'type' => 'out',
            'quantity' => 4,
            'reason' => 'Vente test',
        ]);

        $product->refresh();
        $this->assertEquals(6, $product->quantity);
    }

    public function test_insufficient_stock_fails_for_out_movement(): void
    {
        $product = Product::factory()->create(['quantity' => 5]);

        $response = $this->actingAs($this->user)->post(route('admin.stock.movement', $product), [
            'type' => 'out',
            'quantity' => 10,
        ]);

        $response->assertSessionHasErrors('quantity');
        $product->refresh();
        $this->assertEquals(5, $product->quantity);
    }

    public function test_adjustment_movement_sets_absolute_quantity(): void
    {
        $product = Product::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($this->user)->post(route('admin.stock.movement', $product), [
            'type' => 'adjustment',
            'quantity' => 50,
        ]);

        $product->refresh();
        $this->assertEquals(50, $product->quantity);
    }
}
