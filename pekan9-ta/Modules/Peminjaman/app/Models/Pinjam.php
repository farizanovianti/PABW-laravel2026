<?php

namespace Modules\Peminjaman\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Database\Factories\PinjamFactory;

class Pinjam extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_peminjam',
        'judul_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'bukti',
        'nama_bukti',
    ];

    protected $appends = ['bukti_url'];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date:Y-m-d',
            'tanggal_kembali' => 'date:Y-m-d',
        ];
    }

    protected function buktiUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->bukti) {
                return null;
            }

            return Storage::disk('public')->url($this->bukti);
        });
    }

    protected static function newFactory(): PinjamFactory
    {
        return PinjamFactory::new();
    }
}
