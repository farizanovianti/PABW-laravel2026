<?php

namespace Modules\Perpustakaan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\Perpustakaan\Http\Requests\BukuRequest;
use Modules\Perpustakaan\Models\Buku;

class PerpustakaanController extends Controller
{
    public function index(): View
    {
        return view('perpustakaan::index');
    }

    public function getData(): JsonResponse
    {
        return response()->json(Buku::latest()->get());
    }

    public function store(BukuRequest $request): JsonResponse
    {
        Buku::create($request->validated());

        return response()->json(['success' => 'Buku berhasil ditambahkan.']);
    }


    public function edit(Buku $buku): JsonResponse
    {
        return response()->json($buku);
    }

    public function update(BukuRequest $request, Buku $buku): JsonResponse
    {
        $buku->update($request->validated());

        return response()->json(['success' => 'Buku berhasil diperbarui.']);
    }


    public function destroy(Buku $buku): JsonResponse
    {
        $buku->delete();

        return response()->json(['success' => 'Buku berhasil dihapus.']);
    }
}
