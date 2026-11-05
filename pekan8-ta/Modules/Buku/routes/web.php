<?php
use Illuminate\Support\Facades\Route;
use Modules\Buku\Http\Controllers\BukuController;

// admin dan user dapat melihat daftar buku
Route::middleware(['auth', 'role:admin,user'])->group(function () {
    Route::get('buku', [BukuController::class, 'index'])->name('buku.index');
});

// hanya admin yang dapat menambah, mengubah, dan menghapus buku
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('buku', BukuController::class)->except(['index', 'show']);
});
