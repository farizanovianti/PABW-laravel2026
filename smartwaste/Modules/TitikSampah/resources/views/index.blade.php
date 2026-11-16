@extends('layouts.app')
@section('title', 'Data TPS')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data TPS</h4>
        @if (Auth::user()->role == 'admin')
            <a href="{{ route('titiksampah.create') }}" class="btn btn-primary">+ Tambah</a>
        @endif
    </div>

    <form action="{{ route('titiksampah.index') }}" method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
            placeholder="Cari nama / kecamatan / kapasitas">
        <button class="btn btn-outline-primary">Cari</button>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kecamatan</th>
                        <th>Deskripsi</th>
                        <th>Kapasitas (Kg)</th>
                        @if (Auth::user()->role == 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($titiksampah as $item)
                        <tr>
                            <td>{{ $titiksampah->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nama_tps }}</td>
                            <td>{{ $item->kecamatan }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>{{ $item->kapasitas_kg }}</td>
                            @if (Auth::user()->role == 'admin')
                                <td class="text-nowrap">
                                    <a href="{{ route('titiksampah.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('titiksampah.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin hapus TPS ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $titiksampah->links() }}</div>
@endsection
