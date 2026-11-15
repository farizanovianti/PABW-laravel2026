<?php

namespace Modules\Perpustakaan\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Perpustakaan\Models\Buku;

class PerpustakaanDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBuku = [
            ['kode_buku' => 'BK-001', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'kategori' => 'Novel', 'stok' => 7],
            ['kode_buku' => 'BK-002', 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Novel', 'stok' => 4],
            ['kode_buku' => 'BK-003', 'judul' => 'Pemrograman Web dengan Laravel', 'penulis' => 'Budi Raharjo', 'kategori' => 'Teknologi', 'stok' => 10],
            ['kode_buku' => 'BK-004', 'judul' => 'Basis Data Relasional', 'penulis' => 'Fathansyah', 'kategori' => 'Teknologi', 'stok' => 6],
            ['kode_buku' => 'BK-005', 'judul' => 'Algoritma dan Struktur Data', 'penulis' => 'Rinaldi Munir', 'kategori' => 'Teknologi', 'stok' => 5],
            ['kode_buku' => 'BK-006', 'judul' => 'Sejarah Indonesia Modern', 'penulis' => 'M.C. Ricklefs', 'kategori' => 'Sejarah', 'stok' => 3],
            ['kode_buku' => 'BK-007', 'judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'kategori' => 'Pengembangan Diri', 'stok' => 8],
            ['kode_buku' => 'BK-008', 'judul' => 'Pengantar Ilmu Ekonomi', 'penulis' => 'Sadono Sukirno', 'kategori' => 'Ekonomi', 'stok' => 2],
            ['kode_buku' => 'BK-009', 'judul' => 'Kalkulus Jilid 1', 'penulis' => 'Edwin J. Purcell', 'kategori' => 'Matematika', 'stok' => 0],
            ['kode_buku' => 'BK-010', 'judul' => 'Cantik Itu Luka', 'penulis' => 'Eka Kurniawan', 'kategori' => 'Novel', 'stok' => 5],
        ];

        foreach ($daftarBuku as $buku) {
            Buku::create($buku);
        }
    }
}
