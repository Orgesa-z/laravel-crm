<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Note;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $sales = User::factory()->create([
            'name' => 'Sales User',
            'email' => 'sales@example.com',
            'role' => 'sales',
        ]);

        foreach ([$admin, $sales] as $user) {
            Client::factory(8)->for($user)
                ->has(Deal::factory(3)->has(Note::factory(2)->for($user)))
                ->create();
        }
    }
}
