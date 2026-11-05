<?php
namespace Modules\Buku\Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;

class BukuDatabaseSeeder extends Seeder
{
    /**
    * Seed contoh data buku.
    */
    public function run(): void
    {
        $bukus = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 3],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 4],
            ['Pemrograman Web dengan Laravel', 'Budi Raharjo', 'Informatika', 2023, 6],
            ['Basis Data', 'Fathansyah', 'Informatika', 2018, 2],
            ['Algoritma dan Pemrograman', 'Rinaldi Munir', 'Informatika', 2016, 0],
            ['Rekayasa Perangkat Lunak', 'Rosa A.S.', 'Informatika', 2019, 3],
            ['Sistem Informasi Manajemen', 'Jogiyanto', 'Andi', 2017, 2],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 2002, 1],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 7],
            ['Atomic Habits (Terjemahan)', 'James Clear', 'Gramedia', 2019, 4],
            ['Pengantar Kota Cerdas', 'Suhono Harso Supangkat', 'ITB Press', 2020, 2],
        ];

        foreach ($bukus as $buku) {
            Buku::create([
                'judul' => $buku[0],
                'penulis' => $buku[1],
                'penerbit' => $buku[2],
                'tahun_terbit' => $buku[3],
                'stok' => $buku[4],
            ]);
        }
    }
}
