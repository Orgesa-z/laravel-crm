<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/clients')->assertRedirect('/login');
    }

    public function test_sales_user_can_view_own_client(): void
    {
        $user = User::factory()->create(['role' => 'sales']);
        $client = Client::factory()->for($user)->create();

        $this->actingAs($user)->get("/clients/{$client->id}")->assertOk();
    }

    public function test_sales_user_cannot_view_another_users_client(): void
    {
        $user = User::factory()->create(['role' => 'sales']);
        $client = Client::factory()->create();

        $this->actingAs($user)->get("/clients/{$client->id}")->assertForbidden();
    }

    public function test_sales_user_cannot_delete_another_users_client(): void
    {
        $user = User::factory()->create(['role' => 'sales']);
        $client = Client::factory()->create();

        $this->actingAs($user)->delete("/clients/{$client->id}")->assertForbidden();

        $this->assertDatabaseHas('clients', ['id' => $client->id]);
    }

    public function test_admin_can_view_any_client(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();

        $this->actingAs($admin)->get("/clients/{$client->id}")->assertOk();
    }

    public function test_client_can_be_created_with_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'sales']);

        $this->actingAs($user)
            ->post('/clients', ['name' => 'Test Client', 'status' => 'lead'])
            ->assertRedirect(route('clients.index'));

        $this->assertDatabaseHas('clients', ['name' => 'Test Client', 'user_id' => $user->id]);
    }

    public function test_client_requires_a_name(): void
    {
        $user = User::factory()->create(['role' => 'sales']);

        $this->actingAs($user)
            ->post('/clients', ['status' => 'lead'])
            ->assertSessionHasErrors('name');
    }
}