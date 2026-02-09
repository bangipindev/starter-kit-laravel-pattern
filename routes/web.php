<?php

use Illuminate\Support\Facades\Route;

/**
 * MATIKAN JIKA TIDAK DIGUNAKAN
 */

Route::get('/info-server', function(){
    dd(phpinfo());
});

// Route::view('/', 'welcome');
Route::view('/', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
