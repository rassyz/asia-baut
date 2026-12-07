<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Dihapus bersama view-nya setelah validasi desain selesai.
    Route::view('desain', 'desain')->name('desain');
});


Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('ping', fn() => 'admin-ok')->name('ping');
});

Route::middleware(['auth', 'verified', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('ping', fn() => 'teknisi-ok')->name('ping');
});

require __DIR__ . '/settings.php';
