<?php

namespace Modules\Peminjaman\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Peminjaman\Models\Pinjam;

class PinjamFactory extends Factory
{
    protected $model = Pinjam::class;

    public function definition(): array
    {
        $tanggalPinjam = fake()->dateTimeBetween('-1 month', 'now');

        return [
            'nama_peminjam' => fake()->name(),
            'judul_buku' => fake()->sentence(3),
            'tanggal_pinjam' => $tanggalPinjam->format('Y-m-d'),
            'tanggal_kembali' => (clone $tanggalPinjam)->modify('+7 days')->format('Y-m-d'),
            'status' => 'Dipinjam',
            'bukti' => null,
            'nama_bukti' => null,
        ];
    }
}
