@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-title mb-4">
        <h4 class="mb-1">Halo, {{ auth()->user()->name }}</h4>
        <p class="text-muted mb-0">
            Anda login sebagai
            <span class="badge badge-role {{ auth()->user()->role->value }}">{{ auth()->user()->role->label() }}</span>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-box teal"><i class="bi bi-journal-bookmark"></i></span>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Jumlah Buku</div>
                        <div class="fs-4 fw-semibold">{{ $totalBuku }}</div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 pt-0">
                    <a href="{{ route('buku.index') }}" class="small text-decoration-none">
                        Kelola data buku <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-box amber"><i class="bi bi-stack"></i></span>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Total Stok</div>
                        <div class="fs-4 fw-semibold">{{ $totalStok }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-box rose"><i class="bi bi-exclamation-octagon"></i></span>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Stok Habis</div>
                        <div class="fs-4 fw-semibold">{{ $bukuHabis }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body small text-muted">
            <i class="bi bi-info-circle me-1"></i>
            @if (auth()->user()->isAdmin())
                Sebagai <strong>Admin</strong>, Anda dapat melihat, menambah, mengubah, dan menghapus buku.
            @else
                Sebagai <strong>Petugas</strong>, Anda dapat melihat dan menambah buku. Ubah dan hapus hanya untuk Admin.
            @endif
        </div>
    </div>
@endsection
