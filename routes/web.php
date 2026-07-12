<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return redirect()->route('products.index');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    // Export PDF
    Route::get('/products/pdf', [ProductController::class, 'exportPDF'])
        ->name('products.pdf');

    // Export CSV (Excel)
    Route::get('/products/csv', [ProductController::class, 'exportCSV'])
        ->name('products.csv');

    // Stock In
    Route::post('/products/{product}/stock-in', [ProductController::class, 'stockIn'])
        ->name('products.stockin');

    // Stock Out
    Route::post('/products/{product}/stock-out', [ProductController::class, 'stockOut'])
        ->name('products.stockout');

    // CRUD
    Route::resource('products', ProductController::class);

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';