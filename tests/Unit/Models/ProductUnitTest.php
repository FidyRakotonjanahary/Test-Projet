<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_image_from_storage_when_model_is_deleted(): void
    {
        Storage::fake('public');

        $imagePath = UploadedFile::fake()->create('product.jpg', 100)->store('products', 'public');

        $product = Product::factory()->create([
            'image' => $imagePath
        ]);

        Storage::disk('public')->assertExists($imagePath);

        $product->delete();

        Storage::disk('public')->assertMissing($imagePath);
    }
}
