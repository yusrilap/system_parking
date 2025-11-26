<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Officer\ParkingController as OfficerParkingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Redirect dashboard sesuai role
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'officer') {
        return redirect()->route('officer.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth'])->name('dashboard');

// ==================== ADMIN ====================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

    });


// ==================== OFFICER ====================
Route::middleware(['auth', 'role:officer'])
    ->prefix('officer')
    ->name('officer.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('officer.dashboard');
        })->name('dashboard');

        Route::get('parking/check-in', [OfficerParkingController::class, 'create'])
            ->name('parking.checkin');

        Route::post('parking/check-in', [OfficerParkingController::class, 'store'])
            ->name('parking.checkin.store');

        Route::get('parking/active', [OfficerParkingController::class, 'active'])
            ->name('parking.active');

        Route::post('parking/{transaction}/checkout', [OfficerParkingController::class, 'checkout'])
            ->name('parking.checkout');

        Route::get('parking/slots', [OfficerParkingController::class, 'slots'])
            ->name('parking.slots');
    });



// ==================== USER ====================
Route::middleware(['auth','role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('user.dashboard');
        })->name('dashboard');

        Route::get('/transactions', [App\Http\Controllers\User\TransactionController::class, 'index'])
            ->name('transactions.index');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
