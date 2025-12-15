<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LamaranController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [JobController::class, 'index'])->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');

    Route::get('/admin/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
    Route::put('/admin/lamaran/{lamaran}', [LamaranController::class, 'update'])->name('lamaran.update');
});

/*
|--------------------------------------------------------------------------
| DETAIL LOWONGAN (PALING BAWAH)
|--------------------------------------------------------------------------
*/

Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

/*
|--------------------------------------------------------------------------
| DASHBOARD & PROFILE
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| PELAMAR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pelamar'])->group(function () {
    Route::get('/lamar/{job}', [LamaranController::class, 'create'])->name('lamaran.create');
    Route::post('/lamar/{job}', [LamaranController::class, 'store'])->name('lamaran.store');
});

require __DIR__.'/auth.php';
