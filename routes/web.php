<?php

use App\Http\Controllers\FiguraController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::resource('figuras', FiguraController::class);
});

require __DIR__.'/settings.php';
