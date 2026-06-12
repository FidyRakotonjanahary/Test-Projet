<?php

namespace Tests\Feature\Admin;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_clients_index_page_is_rendered(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.clients.index'));

        $response->assertStatus(200);
    }

    public function test_clients_can_be_filtered_by_search(): void
    {
        Client::factory()->create(['name' => 'Jean Dupont', 'email' => 'jean@test.com']);
        Client::factory()->create(['name' => 'Marie Curie', 'email' => 'marie@test.com']);

        $response = $this->actingAs($this->user)->get(route('admin.clients.index', ['search' => 'Dupont']));

        $response->assertInertia(
            fn($page) => $page
                ->has('clients.data', 1)
                ->where('clients.data.0.name', 'Jean Dupont')
        );
    }

    public function test_clients_can_be_created(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.clients.store'), [
            'name' => 'Client Test',
            'email' => 'test@client.com',
            'phone' => '0102030405',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('clients', ['name' => 'Client Test', 'is_active' => true]);
        $response->assertRedirect(route('admin.clients.index'));
    }

    public function test_clients_can_be_updated(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->user)->put(route('admin.clients.update', $client), [
            'name' => 'Nom Mis à Jour',
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'Nom Mis à Jour',
            'is_active' => false
        ]);
    }

    public function test_clients_can_be_deleted(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->user)->delete(route('admin.clients.destroy', $client));

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }
}
