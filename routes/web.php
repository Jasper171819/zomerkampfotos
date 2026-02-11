<?php

use App\Http\Controllers\WeekController;
use Illuminate\Support\Facades\Route;

// Homepage (heb je al)
Route::get('/', function () {
    return view('welcome');
})->name('home');  // ← Voeg ->name('home') toe!

// Week login pagina
Route::get('/week/{week}', [WeekController::class, 'showLogin'])->name('week.login');

// Week wachtwoord check
Route::post('/week/{week}/authenticate', [WeekController::class, 'authenticate'])->name('week.authenticate');

// Kampen overzicht (na login)
Route::get('/week/{week}/kampen', [WeekController::class, 'showCamps'])
    ->middleware('week.auth')
    ->name('week.camps');

// Leiding routes blijven in routes/auth.php staan!
