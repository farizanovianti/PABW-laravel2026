<?php
namespace Modules\Peminjaman\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Http\Requests\PinjamRequest;
use Modules\Peminjaman\Models\Pinjam;

class PeminjamanController extends Controller
{
    /**
    * Display the page. Data is loaded via AJAX.
    */
    public function index(): View
    {
        return view('peminjaman::index', [
            'judulBukus' => Buku::orderBy('judul')->pluck('judul'),
        ]);
    }

    /**
    * Return all loans as JSON.
    */
    public function getData(): JsonResponse
    {
        return response()->json(Pinjam::latest()->get());
    }

    /**
    * Store a newly created loan together with its uploaded proof.
    */
    public function store(PinjamRequest $request): JsonResponse
    {
        $data = $request->safe()->except('bukti');
        $file = $request->file('bukti');
        $data['bukti'] = $file->store('bukti_peminjaman', 'public');
        $data['nama_bukti'] = $file->getClientOriginalName();
        Pinjam::create($data);

        return response()->json(['success' => 'Data peminjaman berhasil disimpan.']);
    }

    /**
    * Return a single loan for the edit form.
    */
    public function edit(Pinjam $pinjam): JsonResponse
    {
        return response()->json($pinjam);
    }

    /**
    * Update the specified loan. The old proof is replaced only when a new one is uploaded.
    */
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

    /**
    * Remove the specified loan and its uploaded proof.
    */
    public function destroy(Pinjam $pinjam): JsonResponse
    {
        if ($pinjam->bukti) {
            Storage::disk('public')->delete($pinjam->bukti);
        }

        $pinjam->delete();
        return response()->json(['success' => 'Data peminjaman berhasil dihapus.']);
    }
}
