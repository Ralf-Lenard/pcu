<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\ScreenshotController;
use App\Http\Controllers\PrintController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/screenshots', 
    [ScreenshotController::class, 'index']
)->name('screenshots.index');

Route::post('/screenshots', 
    [ScreenshotController::class, 'store']
)->name('screenshots.store');

Route::put('/screenshots/{screenshot}', 
    [ScreenshotController::class, 'update']
)->name('screenshots.update');

Route::delete('/screenshots/{screenshot}', 
    [ScreenshotController::class, 'destroy']
)->name('screenshots.destroy');

Route::delete('/screenshots/bulk-delete', [ScreenshotController::class, 'bulkDestroy'])->name('screenshots.bulkDestroy');

// Route::get('/screenshots/{screenshot}/print', [PrintController::class, 'print'])->name('screenshots.print');
Route::get('/screenshots/print/bulk', [PrintController::class, 'bulkPrint'])->name('screenshots.bulkPrint');



require __DIR__.'/settings.php';
