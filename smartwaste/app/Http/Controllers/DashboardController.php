<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Modules\TitikSampah\Models\TitikSampah;
use Modules\Laporan\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'admin') {
            $data = [
                'jumlahTPS' => TitikSampah::count(),
                'jumlahLaporan' => Laporan::count(),
                'meluap' => Laporan::where('status_kondisi', 'Meluap')->count(),
            ];
            return view('dashboard.admin', $data);
        }

        $data = [
            'laporanSaya' => Laporan::where('user_id', $user->id)->count(),
            'dikirim' => Laporan::where('user_id', $user->id)->where('status_kondisi', 'Dikirim')->count(),
        ];
        return view('dashboard.warga', $data);
    }
}
