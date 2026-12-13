<?php

use App\Http\Controllers\AnfrageController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', 'anfragen')->name('dashboard');

    Route::resource('anfragen', AnfrageController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['anfragen' => 'anfrage']);

    Route::post('anfragen/{anfrage}/analyse', [AnfrageController::class, 'analyse'])
        ->middleware('throttle:10,1')
        ->name('anfragen.analyse');
    Route::put('anfragen/{anfrage}/brief', [AnfrageController::class, 'updateBrief'])->name('anfragen.brief.update');
    Route::post('anfragen/{anfrage}/freigabe', [AnfrageController::class, 'approve'])->name('anfragen.freigabe');
    Route::get('anfragen/{anfrage}/brief.md', [AnfrageController::class, 'export'])->name('anfragen.brief.export');
});

require __DIR__.'/settings.php';
