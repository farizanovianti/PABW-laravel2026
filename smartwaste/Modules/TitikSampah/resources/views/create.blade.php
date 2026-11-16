@extends('layouts.app')
@section('title', 'Tambah TPS')

@section('content')
    <div class="card col-md-7 mx-auto">
        <div class="card-body">
            <h4 class="mb-3">Tambah TPS</h4>
            <form action="{{ route('titiksampah.store') }}" method="POST">
                @csrf
                @include('titiksampah::partials.form', ['titiksampah' => null])
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('titiksampah.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
