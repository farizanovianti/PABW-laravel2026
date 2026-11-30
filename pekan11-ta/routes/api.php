<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\LoansController;
use Illuminate\Support\Facades\Route;


Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/books', [BooksController::class, 'index']); 
Route::get('/books/{id}', [BooksController::class, 'show']); 

Route::get('/books/{id}/cover', [BooksController::class, 'file']);

Route::middleware(['auth:sanctum'])->group(function () {    
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    Route::post('/books', [BooksController::class, 'store']); 
    Route::patch('/books/{id}', [BooksController::class, 'update']); 
    Route::delete('/books/{id}', [BooksController::class, 'destroy']); 

    Route::get('/loans', [LoansController::class, 'index']); 
    Route::post('/loans', [LoansController::class, 'store']); 
    Route::get('/loans/{id}', [LoansController::class, 'show']); 
    Route::patch('/loans/{id}', [LoansController::class, 'update']); 
    Route::delete('/loans/{id}', [LoansController::class, 'destroy']); 
});
