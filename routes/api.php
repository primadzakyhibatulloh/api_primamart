<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Route Public (Bisa diakses tanpa login)
Route::post('/register', [ApiController::class, 'register']);
Route::post('/login', [ApiController::class, 'login']);

// Route Protected (Harus login dulu / pakai Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);
    
    // CRUD Buku
    Route::get('/books', [ApiController::class, 'getAllBooks']);
    Route::post('/books', [ApiController::class, 'storeBook']);
    Route::put('/books/{id}', [ApiController::class, 'updateBook']);
    Route::delete('/books/{id}', [ApiController::class, 'deleteBook']);
});