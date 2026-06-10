<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\CategoryController;

// Pagrindinis puslapis (pasisveikinimas)
Route::get('/', function () {
    return view('welcome');
});

// Visi maršrutai, kuriems reikia prisijungimo
Route::middleware('auth')->group(function () {

    // Svarbiausias pakeitimas: Dashboard kelias dabar iškart nukreipia į finansus!
    Route::get('/dashboard', function () {
        return redirect()->route('finances.index');
    })->name('dashboard');

    // Finansų modulio maršrutai
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');
    Route::get('/finances/create', [FinanceController::class, 'create'])->name('finances.create');
    Route::post('/finances', [FinanceController::class, 'store'])->name('finances.store');
    Route::delete('/finances/{finance}', [FinanceController::class, 'destroy'])->name('finances.destroy');
     Route::get('/finances/export-pdf', [FinanceController::class, 'exportPdf'])->name('finances.pdf');
    // Kategorijų CRUD maršrutai
    Route::resource('categories', CategoryController::class);

    // Profilio valdymas
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze autentifikacijos maršrutai
require __DIR__ . '/auth.php';