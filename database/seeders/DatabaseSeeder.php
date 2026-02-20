<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user=User::factory()->create([
            'name' => 'Coffee Lover',
            'email' => 'test@example.com',
        ]);

        $user->accessCard()->create([
        'card_number' => 'OFFICE-001'
    ]);
    $this->call(ItemSeeder::class);
    }
}
