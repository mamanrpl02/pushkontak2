<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'user.active'])->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/push', fn() => view('push'))->name('push');

    Route::get('/history', fn() => view('history'))->name('history');

    Route::get('/profile', fn() => view('profile'))->name('profile');
});



require __DIR__ . '/auth.php';
