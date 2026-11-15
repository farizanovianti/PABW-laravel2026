<?php

use Illuminate\Support\Facades\Route;
use Modules\Perpustakaan\Http\Controllers\PerpustakaanController;

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('buku', [PerpustakaanController::class, 'index'])->name('buku.index');
    Route::get('buku/data', [PerpustakaanController::class, 'getData'])->name('buku.data');
    Route::post('buku', [PerpustakaanController::class, 'store'])->name('buku.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('buku/{buku}/edit', [PerpustakaanController::class, 'edit'])->name('buku.edit');
    Route::put('buku/{buku}', [PerpustakaanController::class, 'update'])->name('buku.update');
    Route::delete('buku/{buku}', [PerpustakaanController::class, 'destroy'])->name('buku.destroy');
});
