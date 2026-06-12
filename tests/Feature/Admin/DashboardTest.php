<?php

namespace Tests\Feature\Admin;

use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_dashboard_page_is_rendered_with_stats(): void
    {
        // Setup data
        Product::factory()->count(5)->create(['is_active' => true]);
        Product::factory()->count(2)->create(['is_active' => false]);

        Client::factory()->count(3)->create(['is_active' => true]);
        Client::factory()->count(4)->create(['is_active' => false]);

        $response = $this->actingAs($this->user)->get(route('admin.dashboard'));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) => $page
                ->component('Admin/Dashboard')
                ->has(
                    'stats',
                    fn(Assert $page) => $page
                        ->where('total_products', 7)
                        ->where('active_products', 5)
                        ->where('total_clients', 7)
                        ->where('active_clients', 3) // Verify this is now correct
                        ->etc()
                )
        );
    }
}
