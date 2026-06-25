<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\PositionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:superadmin|pengurus'])->group(function () {
    Route::resource('members', MemberController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('organization')->name('organization.')->group(function () {
    // Org Chart View
    Route::get('/', [OrganizationController::class, 'index'])->name('index');
    
    // Superadmin & Pengurus only management
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::resource('periods', PeriodController::class);
        Route::patch('periods/{period}/activate', [PeriodController::class, 'activate'])->name('periods.activate');

        Route::resource('periods.divisions', DivisionController::class)->except(['show'])->shallow();
        Route::resource('divisions.positions', PositionController::class)->except(['show'])->shallow();
    });
});

require __DIR__.'/auth.php';
