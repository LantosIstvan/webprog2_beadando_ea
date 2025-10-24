<?php

use App\Http\Controllers\AdatbazisController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Blade alapú útvonalak

/* // Route::get('/', fn() => redirect()->route('fooldal'));
Route::get('/', fn() => redirect()->route('fooldal'))->name('home');
Route::get('/fooldal', fn() => View::make("fooldal"))->name('fooldal'); */

/* Route::get('/', fn() => View::make("fooldal"))->name('home');
Route::get('/fooldal', fn() => redirect()->route('home'))->name('fooldal'); */

Route::get('/', fn() => View::make("fooldal"));
Route::get('/fooldal', fn() => redirect('/'))->name('fooldal');

// Route::get('/adatbazis', [AdatbazisController::class, 'index'])->name('adatbazis.index');
Route::middleware('perpage')->group(fn () =>
    Route::get('/adatbazis', [AdatbazisController::class, 'index'])
        ->name('adatbazis.index')
);

Route::get('/kapcsolat', fn() => redirect()->route('fooldal'))->name('kapcsolat');
Route::get('/uzenetek', fn() => redirect()->route('fooldal'))->name('uzenetek');
Route::get('/diagram', fn() => redirect()->route('fooldal'))->name('diagram');
Route::get('/crud', fn() => redirect()->route('fooldal'))->name('crud');
// Route::get('/admin', fn() => redirect()->route('fooldal'))->name('admin');

// React alapú útvonalak

/* Route::middleware(['auth', 'verified'])->group(function () {
    // A dashboard, ami a bejelentkezés utáni főoldal.
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    // Az /admin útvonal logikailag ide tartozik.
    // Csak bejelentkezett felhasználó érheti el, és átirányít a dashboardra.
    Route::get('/admin', fn() => redirect()->route('dashboard'))->name('admin');

    // Betölti a beállításokhoz tartozó útvonalakat (profile, password, stb.)
    require __DIR__.'/settings.php';
}); */

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    // Route::get('/admin', fn() => redirect()->route('dashboard'))->name('admin');
    Route::get('/admin', fn() => redirect()->route('fooldal'))->name('admin');

    require __DIR__.'/settings.php';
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
