<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Show the form
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Process the form
Route::post('/login', [AuthController::class, 'handleLogin']);

// routes/web.php

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');