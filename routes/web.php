<?php

use App\Http\Controllers\AnfrageController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', 'anfragen')->name('dashboard');

    Route::resource('anfragen', AnfrageController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['anfragen' => 'anfrage']);
});

require __DIR__.'/settings.php';
