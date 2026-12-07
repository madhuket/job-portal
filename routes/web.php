<?php

use App\Enums\UserRole;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        UserRole::Admin => redirect()->route('admin.dashboard'),
        UserRole::Employer => redirect()->route('employer.dashboard'),
        UserRole::Candidate => redirect()->route('candidate.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard')
        ->middleware('role:admin')->name('admin.dashboard');

    Route::view('/employer/dashboard', 'employer.dashboard')
        ->middleware('role:employer')->name('employer.dashboard');

    Route::view('/candidate/dashboard', 'candidate.dashboard')
        ->middleware('role:candidate')->name('candidate.dashboard');
});

require __DIR__.'/auth.php';
