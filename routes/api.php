<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// User registration
Route::post('/register', [AuthController::class, 'register']);

// User login
Route::post('/login', [AuthController::class, 'login']);
