<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

// Public Landing Page & Tournament Hub
Route::get('/', [TournamentController::class, 'index'])->name('home');
Route::view('welcome', 'welcome')->name('welcome');
Route::get('/tournaments/{tournament}/bracket', [TournamentController::class, 'bracket'])->name('tournaments.bracket');
Route::get('/leaderboard', [TournamentController::class, 'leaderboard'])->name('leaderboard');

// Authenticated Player Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/tournaments/{tournament}/register', [TournamentController::class, 'register'])->name('tournaments.register');
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('profile', 'profile')->name('profile');
});

// Secured Admin & Tournament Director Route Group
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
});

require __DIR__.'/auth.php';
