<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\TitikSampah\Database\Seeders\TitikSampahDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name'     => 'Pak Budi',
            'email'    => 'pakbudi@warga.com',
            'password' => Hash::make('password'),
            'role'     => 'warga',
        ]);

        $this->call(TitikSampahDatabaseSeeder::class);
    }
}
