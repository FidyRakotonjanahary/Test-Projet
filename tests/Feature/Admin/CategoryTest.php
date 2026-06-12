<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_categories_index_page_is_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.categories.index'));

        $response->assertStatus(200);
    }

    public function test_categories_can_be_filtered_by_search(): void
    {
        Category::factory()->create(['name' => 'Électronique']);
        Category::factory()->create(['name' => 'Vêtements']);

        $response = $this->actingAs($this->user)->get(route('admin.categories.index', ['search' => 'Élec']));

        $response->assertStatus(200);
        $response->assertInertia(
            fn($page) => $page
                ->has('categories.data', 1)
                ->where('categories.data.0.name', 'Électronique')
        );
    }

    public function test_categories_can_be_created(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.categories.store'), [
            'name' => 'Nouvelle Categorie',
            'description' => 'Description de test',
        ]);

        $this->assertDatabaseHas('categories', ['name' => 'Nouvelle Categorie']);
        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
    }

    public function test_categories_can_be_updated(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->put(route('admin.categories.update', $category), [
            'name' => 'Nom Modifié',
            'slug' => 'nom-modifie',
            'description' => 'Description modifiée',
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Nom Modifié',
        ]);
        $response->assertRedirect(route('admin.categories.index'));
    }

    public function test_empty_categories_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->delete(route('admin.categories.destroy', $category));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $response->assertRedirect(route('admin.categories.index'));
    }

    public function test_categories_with_products_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->user)->delete(route('admin.categories.destroy', $category));

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $response->assertSessionHasErrors('delete');
    }
}
