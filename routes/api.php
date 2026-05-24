<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Rute ini akan diakses di Postman dengan URL:
// http://127.0.0.1:8000/api/login
// http://127.0.0.1:8000/api/register

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Jika nanti butuh logout via API
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
