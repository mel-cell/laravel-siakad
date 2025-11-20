<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', fn () => view('welcome'));

Route::get('/dashboard', function () {
    if (Auth::user()->role === 'student') {
        return view('student-dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/krs', function () {
        return view('krs');
    })->name('krs');

    Route::get('/khs', function () {
        return view('khs');
    })->name('khs');
});

require __DIR__.'/auth.php';
