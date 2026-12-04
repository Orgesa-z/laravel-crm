<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token']);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertUnprocessable();
    }

    public function test_guests_cannot_list_clients(): void
    {
        $this->getJson('/api/clients')->assertUnauthorized();
    }

    public function test_sales_user_only_lists_own_clients(): void
    {
        $user = User::factory()->create(['role' => 'sales']);
        Client::factory(2)->for($user)->create();
        Client::factory(3)->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/clients')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_sales_user_cannot_view_another_users_client(): void
    {
        $user = User::factory()->create(['role' => 'sales']);
        $client = Client::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson("/api/clients/{$client->id}")->assertForbidden();
    }

    public function test_client_can_be_created_through_the_api(): void
    {
        $user = User::factory()->create(['role' => 'sales']);

        Sanctum::actingAs($user);

        $this->postJson('/api/clients', ['name' => 'API Client', 'status' => 'lead'])
            ->assertCreated();

        $this->assertDatabaseHas('clients', ['name' => 'API Client', 'user_id' => $user->id]);
    }

    public function test_creating_a_client_requires_a_name(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/clients', ['status' => 'lead'])
            ->assertUnprocessable();
    }
}