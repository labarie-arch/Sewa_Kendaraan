<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehicleTypeController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\MyRentalsController;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/catalog');
    }
    return view('welcome');
});

// Admin routes (protected by isAdmin middleware)
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Vehicle Types - resource except show, create, edit (using modal)
    Route::get('/vehicle-types', [VehicleTypeController::class, 'index'])->name('vehicle-types.index');
    Route::post('/vehicle-types', [VehicleTypeController::class, 'store'])->name('vehicle-types.store');
    Route::put('/vehicle-types/{vehicleType}', [VehicleTypeController::class, 'update'])->name('vehicle-types.update');
    Route::delete('/vehicle-types/{vehicleType}', [VehicleTypeController::class, 'destroy'])->name('vehicle-types.destroy');

    // Vehicles - resource except show, create, edit (using modal)
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    // Rentals
    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals/{rental}/status', [RentalController::class, 'updateStatus'])->name('rentals.updateStatus');
});

// User routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    // Profile routes (accessible by both admin and user)
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/catalog', [CatalogController::class, 'index'])->name('user.catalog');
    Route::post('/catalog/rent', [CatalogController::class, 'rent'])->name('user.rent');
    Route::get('/my-rentals', [MyRentalsController::class, 'index'])->name('user.my-rentals');
    Route::post('/my-rentals/{rental}/cancel', [MyRentalsController::class, 'cancel'])->name('user.cancel');
});

require __DIR__ . '/auth.php';
