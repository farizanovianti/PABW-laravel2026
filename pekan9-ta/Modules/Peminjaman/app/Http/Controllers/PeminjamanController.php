<?php

namespace Modules\Peminjaman\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Http\Requests\PinjamRequest;
use Modules\Peminjaman\Models\Pinjam;

class PeminjamanController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Peminjaman::index', [
            'judulBukus' => Buku::orderBy('judul')->pluck('judul'),
        ]);
    }

    public function getData(): JsonResponse
    {
        return response()->json(Pinjam::latest()->get());
    }

    public function store(PinjamRequest $request): JsonResponse
    {
        $data = $request->safe()->except('bukti');
        $file = $request->file('bukti');
        $data['bukti'] = $file->store('bukti_peminjaman', 'public');
        $data['nama_bukti'] = $file->getClientOriginalName();

        Pinjam::create($data);

        return response()->json(['success' => 'Data peminjaman berhasil disimpan.']);
    }

    public function edit(Pinjam $pinjam): JsonResponse
    {
        return response()->json($pinjam);
    }

    public function update(PinjamRequest $request, Pinjam $pinjam): JsonResponse
    {
        $data = $request->safe()->except('bukti');

        if ($request->hasFile('bukti')) {
            if ($pinjam->bukti) {
                Storage::disk('public')->delete($pinjam->bukti);
            }

            $file = $request->file('bukti');
            $data['bukti'] = $file->store('bukti_peminjaman', 'public');
            $data['nama_bukti'] = $file->getClientOriginalName();
        }

        $pinjam->update($data);

        return response()->json(['success' => 'Data peminjaman berhasil diperbarui.']);
    }

    public function destroy(Pinjam $pinjam): JsonResponse
    {
        if ($pinjam->bukti) {
            Storage::disk('public')->delete($pinjam->bukti);
        }

        $pinjam->delete();

        return response()->json(['success' => 'Data peminjaman berhasil dihapus.']);
    }
}
