<?php

namespace Modules\TitikSampah\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Laporan\Models\Laporan;
// use Modules\TitikSampah\Database\Factories\TitikSampahFactory;

class TitikSampah extends Model
{
    protected $table = 'titik_sampahs';

    protected $fillable = ['nama_tps', 'kecamatan', 'deskripsi', 'kapasitas_kg'];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'titiksampah_id');
    }
}
