<?php

use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\FooldalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Blade alapú útvonalak

Route::get('/', [FooldalController::class, 'index'])->name('fooldal.index');
Route::post('/fooldal',[FooldalController::class, 'store'])->name('fooldal.store');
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

// React alapú útvonalak

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    // Órai példa
    // Route::get('user', function () { return view('user'); })->name("user");
    // Route::get('admin', 'App\Http\Controllers\AdminController@adminPage');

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
