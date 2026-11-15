<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Perpustakaan\Models\Buku;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'totalBuku' => Buku::count(),
            'totalStok' => Buku::sum('stok'),
            'bukuHabis' => Buku::where('stok', 0)->count(),
        ]);
    }
}
