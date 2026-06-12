<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Storage::fake('public');
    }

    public function test_products_index_page_is_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.products.index'));

        $response->assertStatus(200);
    }

    public function test_products_can_be_created_with_image(): void
    {
        $category = Category::factory()->create();
        $file = UploadedFile::fake()->create('product.jpg', 100);

        $response = $this->actingAs($this->user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Produit Test',
            'sku' => 'TEST-001',
            'price' => 100,
            'quantity' => 10,
            'alert_threshold' => 2,
            'image' => $file,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('products', ['name' => 'Produit Test']);

        $product = Product::where('sku', 'TEST-001')->first();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        $response->assertRedirect(route('admin.products.index'));
    }

    public function test_products_can_be_updated_with_new_image(): void
    {
        $product = Product::factory()->create();
        $oldImage = UploadedFile::fake()->create('old.jpg', 100)->store('products', 'public');
        $product->update(['image' => $oldImage]);

        $newImage = UploadedFile::fake()->create('new.jpg', 100);

        $response = $this->actingAs($this->user)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => 'Nom Modifié',
            'sku' => $product->sku,
            'price' => 150,
            'quantity' => 20,
            'alert_threshold' => 5,
            'image' => $newImage,
        ]);

        Storage::disk('public')->assertMissing($oldImage);
        $product->refresh();
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_deletion_cleans_up_image_and_related_movements(): void
    {
        $product = Product::factory()->create();
        $imagePath = UploadedFile::fake()->create('to_delete.jpg', 100)->store('products', 'public');
        $product->update(['image' => $imagePath]);

        StockMovement::factory()->count(3)->create(['product_id' => $product->id]);

        $response = $this->actingAs($this->user)->delete(route('admin.products.destroy', $product));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('stock_movements', ['product_id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
