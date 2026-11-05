<?php
namespace Modules\Peminjaman\Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Peminjaman\Models\Pinjam;

/**
* @extends Factory<Pinjam>
*/
class PinjamFactory extends Factory
{
    /**
    * The name of the factory's corresponding model.
    */
    protected $model = Pinjam::class;

    /**
    * Define the model's default state.
    *
    * @return array<string, mixed>
    */
    public function definition(): array
    {
        return [
            'nama_peminjam' => fake()->name(),
            'judul_buku' => fake()->sentence(3),
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->addDays(7)->toDateString(),
            'status' => 'Dipinjam',
        ];
    }
}
