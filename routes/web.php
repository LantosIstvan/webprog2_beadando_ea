<?php

use App\Http\Controllers\AdatbazisController;
// use App\Http\Controllers\AdminController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\FooldalController;
use App\Http\Controllers\KapcsolatController;
// use App\Http\Controllers\UzenetekController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Blade alapú útvonalak

Route::get('/', [FooldalController::class, 'index'])->name('fooldal.index');
Route::post('/',[KapcsolatController::class, 'store'])->name('kapcsolat.store');
Route::get('/fooldal', fn() => redirect('/'))->name('fooldal'); // React miatt

Route::middleware('perpage')->group(fn () =>
    Route::get('/adatbazis', [AdatbazisController::class, 'index'])->name('adatbazis.index')
);

Route::get('/kapcsolat', [KapcsolatController::class, 'index'])->name('kapcsolat.index');
Route::post('/kapcsolat',[KapcsolatController::class, 'store'])->name('kapcsolat.store');
Route::get('/diagram',[DiagramController::class, 'index'])->name('diagram.index');
Route::get('/crud', fn() => redirect()->route('fooldal.index'))->name('crud.index');

// React alapú útvonalak

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('/uzenetek', fn() => redirect()->route('fooldal.index'))->name('uzenetek.index');
    // Route::get('/', [UzenetekController::class, 'uzenetek.index'])->name('uzenetek.index');

    Route::get('/admin', fn() => redirect()->route('fooldal.index'))->name('admin.index');
    // Route::get('/', [AdminController::class, 'admin.index'])->name('admin.index');

    require __DIR__.'/settings.php';
});

// "Adatok feltöltése az adatbázisba" fejezet tananyaga szerint

Route::get('/run-migrations', function () {
    return Artisan::call('migrate:fresh', ["--seed" => true, "--force" => true]);
});

/* use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php'; */
