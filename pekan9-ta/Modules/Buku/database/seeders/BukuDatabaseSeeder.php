<?php

namespace Modules\Buku\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;

class BukuDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'stok' => 5],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun_terbit' => 1980, 'stok' => 3],
            ['judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia Pustaka Utama', 'tahun_terbit' => 2009, 'stok' => 4],
            ['judul' => 'Pemrograman Web dengan Laravel', 'penulis' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'stok' => 6],
            ['judul' => 'Belajar React untuk Pemula', 'penulis' => 'Rizky Pratama', 'penerbit' => 'Elex Media Komputindo', 'tahun_terbit' => 2024, 'stok' => 2],
            ['judul' => 'Basis Data Relasional', 'penulis' => 'Fathansyah', 'penerbit' => 'Informatika', 'tahun_terbit' => 2018, 'stok' => 7],
            ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'penerbit' => 'Kompas', 'tahun_terbit' => 2018, 'stok' => 4],
            ['judul' => 'Atomic Habits (Terjemahan)', 'penulis' => 'James Clear', 'penerbit' => 'Gramedia Pustaka Utama', 'tahun_terbit' => 2019, 'stok' => 3],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}
