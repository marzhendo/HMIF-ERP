<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetLoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventMemberController;
use App\Http\Controllers\PositionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:superadmin|pengurus'])->group(function () {
    Route::resource('members', MemberController::class);
    
    // Event Management (CUD)
    Route::resource('events', EventController::class)->except(['index', 'show']);
    Route::patch('/events/{event}/transition', [EventController::class, 'transition'])->name('events.transition');
    Route::post('/events/{event}/members', [EventMemberController::class, 'store'])->name('events.members.store');
    Route::delete('/events/{event}/members/{member}', [EventMemberController::class, 'destroy'])->name('events.members.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Events accessible to all auth users (view only)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    
    // Finance module
    Route::prefix('finance')->name('finance.')->group(function () {
        // View — semua role
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/export', [TransactionController::class, 'export'])->name('export');

        // CUD — pengurus ke atas
        Route::middleware('role:superadmin|pengurus')->group(function () {
            Route::get('/create', [TransactionController::class, 'create'])->name('create');
            Route::post('/', [TransactionController::class, 'store'])->name('store');
            Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
        });
    });

    // Inventory module
    Route::prefix('inventory')->name('inventory.')->group(function () {
        // View — semua role
        Route::get('/', [AssetController::class, 'index'])->name('index');
        Route::get('/{asset}', [AssetController::class, 'show'])->name('show');

        // CUD aset + kelola loan — pengurus ke atas
        Route::middleware('role:superadmin|pengurus')->group(function () {
            Route::resource('assets', AssetController::class)
                ->except(['index', 'show'])
                ->names([
                    'create' => 'assets.create',
                    'store'  => 'assets.store',
                    'edit'   => 'assets.edit',
                    'update' => 'assets.update',
                    'destroy'=> 'assets.destroy',
                ]);

            // Peminjaman
            Route::get('/{asset}/loan/create', [AssetLoanController::class, 'create'])->name('loan.create');
            Route::post('/{asset}/loan', [AssetLoanController::class, 'store'])->name('loan.store');

            // Kembalikan
            Route::patch('/loans/{loan}/return', [AssetLoanController::class, 'returnAsset'])->name('loan.return');
        });
    });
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
