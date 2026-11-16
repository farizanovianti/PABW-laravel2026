<?php

namespace Modules\TitikSampah\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\TitikSampah\Http\Requests\TitikSampahRequest;
use Modules\TitikSampah\Models\TitikSampah;

class TitikSampahController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;

        $titiksampah = TitikSampah::when($cari, function ($query) use ($cari) {
            $query->where('nama_tps', 'like', '%' . $cari . '%')
                  ->orWhere('kecamatan', 'like', '%' . $cari . '%')
                  ->orWhere('kapasitas_kg', 'like', '%' . $cari . '%');
        })->orderBy('id', 'desc')->paginate(5)->withQueryString();

        return view('titiksampah::index', compact('titiksampah', 'cari'));
    }

    public function create()
    {
        return view('titiksampah::create');
    }

    public function store(TitikSampahRequest $request)
    {
        TitikSampah::create($request->validated());

        return redirect()->route('titiksampah.index')->with('success', 'TPS/Titik Sampah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $titiksampah = TitikSampah::findOrFail($id);

        return view('titiksampah::edit', compact('titiksampah'));
    }

    public function update(TitikSampahRequest $request, $id)
    {
        $titiksampah = TitikSampah::findOrFail($id);
        $titiksampah->update($request->validated());

        return redirect()->route('titiksampah.index')->with('success', 'TPS/Titik Sampah berhasil diubah.');
    }

    public function destroy($id)
    {
        $titiksampah = TitikSampah::findOrFail($id);
        $titiksampah->delete();

        return redirect()->route('titiksampah.index')->with('success', 'TPS/Titik Sampah berhasil dihapus.');
    }
}
