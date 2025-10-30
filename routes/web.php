<?php

use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\FooldalController;
use App\Http\Controllers\KapcsolatController;
use App\Http\Controllers\UzenetekController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', [FooldalController::class, 'index'])->name('fooldal.index');
Route::post('/',[KapcsolatController::class, 'store'])->name('kapcsolat.store');
Route::get('/fooldal', fn() => redirect('/'))->name('fooldal'); // React miatt
Route::get('/kapcsolat', [KapcsolatController::class, 'index'])->name('kapcsolat.index');
Route::post('/kapcsolat',[KapcsolatController::class, 'store'])->name('kapcsolat.store');
Route::get('/diagram',[DiagramController::class, 'index'])->name('diagram.index');
Route::middleware('perpage')->group(function() {
    Route::get('/adatbazis', [AdatbazisController::class, 'index'])->name('adatbazis.index');
    Route::get('/crud', fn() => redirect()->route('fooldal.index'))->name('crud.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // React alapú útvonal
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::middleware('perpage')->group(function ()  {
        Route::get('/uzenetek', [UzenetekController::class, 'index'])->name('uzenetek.index');
        Route::middleware('admin')->group(function () {
            Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
            Route::post('/admin',[AdminController::class, 'destroy'])->name('admin.destroy');
        });
    });

    // React alapú útvonal
    require __DIR__.'/settings.php';
});

// "Adatok feltöltése az adatbázisba" fejezet tananyaga szerint
Route::get('/run-migrations', function () {
    return Artisan::call('migrate:fresh', ["--seed" => true, "--force" => true]);
});
