@extends('layouts.app')
@section('title', 'Dashboard Warga')

@section('content')
    <h4>Dashboard Warga</h4>
    <p class="text-secondary">Halo, {{ Auth::user()->name }}. Lihat TPS dan laporkan kondisi sampah.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-body"><small>Laporan Saya</small>
                <h3>{{ $laporanSaya }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body"><small>Dikirim</small>
                <h3 class="text-success">{{ $dikirim }}</h3>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('titiksampah.index') }}" class="btn btn-outline-primary">Lihat TPS</a>
        <a href="{{ route('laporan.index') }}" class="btn btn-primary">Buat Laporan</a>
    </div>
@endsection
