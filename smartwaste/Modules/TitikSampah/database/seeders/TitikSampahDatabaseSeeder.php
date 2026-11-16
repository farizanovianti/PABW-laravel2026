<?php

namespace Modules\TitikSampah\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\TitikSampah\Models\TitikSampah;

class TitikSampahDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_tps' => 'TPS A', 'kecamatan' => 'Batu Ampar', 'deskripsi' => 'TPS di Batu Ampar', 'kapasitas_kg' => 230],
            ['nama_tps' => 'TPS B', 'kecamatan' => 'Kramatjati', 'deskripsi' => 'TPS di Kramatjati', 'kapasitas_kg' => 750],
            ['nama_tps' => 'TPS C', 'kecamatan' => 'Cawang', 'deskripsi' => 'TPS di Cawang', 'kapasitas_kg' => 1000],
            ['nama_tps' => 'TPS D', 'kecamatan' => 'Ciracas', 'deskripsi' => 'TPS di Ciracas', 'kapasitas_kg' => 480],
            ['nama_tps' => 'TPS E', 'kecamatan' => 'Cibubur', 'deskripsi' => 'TPS di Cibubur', 'kapasitas_kg' => 900],
        ];

        foreach ($data as $item) {
            TitikSampah::create($item);
        }
    }
}
