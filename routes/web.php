<?php

use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\LegacyMigrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/purchases');
});

Route::get('/dashboard', function () {
    return redirect('/purchases');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // All authenticated users can view purchases
    Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    
    // Only admins can create, edit, delete
    Route::middleware('role:admin')->group(function () {
        Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('purchases/{purchase}/edit', [PurchaseController::class, 'edit'])->name('purchases.edit');
        Route::put('purchases/{purchase}', [PurchaseController::class, 'update'])->name('purchases.update');
        Route::delete('purchases/{purchase}', [PurchaseController::class, 'destroy'])->name('purchases.destroy');
        
        // Legacy migration endpoint
        Route::post('legacy-migrate', [LegacyMigrationController::class, 'migrate'])->name('legacy.migrate');
    });
});

require __DIR__.'/settings.php';
