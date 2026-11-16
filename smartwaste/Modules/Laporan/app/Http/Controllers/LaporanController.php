<?php

namespace Modules\Laporan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\TitikSampah\Models\TitikSampah;
use Modules\Laporan\Http\Requests\LaporanRequest;
use Modules\Laporan\Models\Laporan;

class LaporanController extends Controller
{
    public function index()
    {
        $titiksampah = TitikSampah::orderBy('nama_tps')->get();

        return view('laporan::index', compact('titiksampah'));
    }

    public function data()
    {
        $query = Laporan::with('user', 'titiksampah')->orderBy('id', 'desc');

        if (Auth::user()->role == 'warga') {
            $query->where('user_id', Auth::id());
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(LaporanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
        }

        $laporan = Laporan::create($data);

        return response()->json(['message' => 'Laporan berhasil dikirim.', 'data' => $laporan], 201);
    }

    public function show($id)
    {
        $laporan = $this->milikSaya($id);

        return response()->json(['data' => $laporan]);
    }

    public function update(LaporanRequest $request, $id)
    {
        $laporan = $this->milikSaya($id);
        $data = $request->validated();

        if ($request->hasFile('foto_bukti')) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }
            $data['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
        } else {
            unset($data['foto']);
        }

        $laporan->update($data);

        return response()->json(['message' => 'Laporan berhasil diubah.', 'data' => $laporan]);
    }

    public function destroy($id)
    {
        $laporan = $this->milikSaya($id);

        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }
        $laporan->delete();

        return response()->json(['message' => 'Laporan berhasil dihapus.']);
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Normal,Penuh,Meluap',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => $request->status]);

        return response()->json(['message' => 'Status laporan diubah menjadi ' . $request->status . '.']);
    }

    private function milikSaya($id)
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->user_id != Auth::id()) {
            abort(403, 'Ini bukan pengaduan milik Anda.');
        }

        return $laporan;
    }
}
