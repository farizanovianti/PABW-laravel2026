<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Perpustakaan\Database\Seeders\PerpustakaanDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@example.com',
            'password' => 'password',
        ]);

        $this->call(PerpustakaanDatabaseSeeder::class);
    }
}
