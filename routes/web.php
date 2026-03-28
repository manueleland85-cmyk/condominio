<?php

use App\Http\Controllers\App\CondominiumController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\InterventionController;
use App\Http\Controllers\App\MessageController;
use App\Http\Controllers\App\ProposalController;
use App\Http\Controllers\App\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/condos', [CondominiumController::class, 'index'])->name('condos.index');
    Route::post('/condos', [CondominiumController::class, 'store'])->name('condos.store');
    Route::get('/condos/{condo}', [CondominiumController::class, 'show'])->name('condos.show');
    Route::delete('/condos/{condo}', [CondominiumController::class, 'destroy'])->name('condos.destroy');

    Route::get('/interventions', [InterventionController::class, 'index'])->name('interventions.index');
    Route::post('/interventions', [InterventionController::class, 'store'])->name('interventions.store');
    Route::patch('/interventions/{intervention}/status', [InterventionController::class, 'updateStatus'])->name('interventions.status');

    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/proposals', [ProposalController::class, 'store'])->name('proposals.store');
    Route::post('/proposals/{message}/accept', [ProposalController::class, 'accept'])->name('proposals.accept');
    Route::post('/proposals/{message}/reject', [ProposalController::class, 'reject'])->name('proposals.reject');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::view('/profile', 'profile.index')->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::fallback(fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));


