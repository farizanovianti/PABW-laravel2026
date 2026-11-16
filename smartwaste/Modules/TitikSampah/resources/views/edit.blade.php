@extends('layouts.app')
@section('title', 'Edit TPS')

@section('content')
    <div class="card col-md-7 mx-auto">
        <div class="card-body">
            <h4 class="mb-3">Edit TPS</h4>
            <form action="{{ route('titiksampah.update', $titiksampah->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('titiksampah::partials.form')
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('titiksampah.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
