<?php

use App\Http\Controllers\AdatbazisController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */

// Route::get("/", function() {return redirect('fooldal');});
// Route::get("/fooldal", function() {return View::make("index");});
Route::get('/', fn() => redirect('fooldal'));
Route::get('/fooldal', fn() => View::make("fooldal"))->name('fooldal');

// Route::get('/adatbazis', fn() => redirect('fooldal'))->name('adatbazis');
Route::get('/adatbazis',[AdatbazisController::class, 'index'])->name('adatbazis.index');
Route::get('/kapcsolat', fn() => redirect('fooldal'))->name('kapcsolat');
Route::get('/uzenetek', fn() => redirect('fooldal'))->name('uzenetek');
Route::get('/diagram', fn() => redirect('fooldal'))->name('diagram');
Route::get('/crud', fn() => redirect('fooldal'))->name('crud');
Route::get('/admin', fn() => redirect('fooldal'))->name('admin');

Route::get('/regisztracio', fn() => redirect('fooldal'))->name('regisztracio');
Route::get('/bejelentkezes', fn() => redirect('fooldal'))->name('bejelentkezes');
Route::get('/kijelentkezes', fn() => redirect('fooldal'))->name('kijelentkezes');
