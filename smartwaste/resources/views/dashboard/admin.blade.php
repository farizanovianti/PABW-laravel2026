@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
    <h4>Dashboard Admin</h4>
    <p class="text-secondary">Halo, {{ Auth::user()->name }}. Kelola TPS dan tindak lanjuti laporan.</p>

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card card-body"><small>Total TPS</small>
                <h3>{{ $jumlahTPS }}</h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-body"><small>Total Laporan</small>
                <h3>{{ $jumlahLaporan }}</h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-body"><small>Meluap</small>
                <h3 class="text-warning">{{ $meluap }}</h3>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('titiksampah.create') }}" class="btn btn-primary">+ Tambah TPS</a>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">Lihat Laporan</a>
    </div>
@endsection
