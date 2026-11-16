<?php

use Illuminate\Support\Facades\Route;
use Modules\TitikSampah\Http\Controllers\TitikSampahController;

Route::middleware('auth')->group(function () {
    Route::get('/titiksampah', [TitikSampahController::class, 'index'])->name('titiksampah.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/titiksampah/create', [TitikSampahController::class, 'create'])->name('titiksampah.create');
        Route::post('/titiksampah', [TitikSampahController::class, 'store'])->name('titiksampah.store');
        Route::get('/titiksampah/{id}/edit', [TitikSampahController::class, 'edit'])->name('titiksampah.edit');
        Route::put('/titiksampah/{id}', [TitikSampahController::class, 'update'])->name('titiksampah.update');
        Route::delete('/titiksampah/{id}', [TitikSampahController::class, 'destroy'])->name('titiksampah.destroy');
    });
});
