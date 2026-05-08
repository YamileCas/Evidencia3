<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HistorybController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::resource('players', PlayerController::class)
        ->middleware('role:admin');

    Route::get('/catalog', [CatalogController::class, 'index'])
        ->name('catalog.index')
        ->middleware('role:admin,almacen,ventas');

    Route::middleware('role:admin,almacen')->group(function () {
        Route::get('/catalog/create', [CatalogController::class, 'create'])
            ->name('catalog.create');

        Route::post('/catalog', [CatalogController::class, 'store'])
            ->name('catalog.store');

        Route::get('/catalog/{catalog}/edit', [CatalogController::class, 'edit'])
            ->name('catalog.edit');

        Route::put('/catalog/{catalog}', [CatalogController::class, 'update'])
            ->name('catalog.update');

        Route::delete('/catalog/{catalog}', [CatalogController::class, 'destroy'])
            ->name('catalog.destroy');
    });

    Route::get('/catalog/{catalog}', [CatalogController::class, 'show'])
        ->name('catalog.show')
        ->middleware('role:admin,almacen,ventas');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index')
        ->middleware('role:admin,ventas,ruta');

    Route::middleware('role:admin,ventas')->group(function () {
        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
            ->name('orders.destroy');
    });

    Route::middleware('role:admin,ruta')->group(function () {
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
            ->name('orders.edit');

        Route::put('/orders/{order}', [OrderController::class, 'update'])
            ->name('orders.update');
    });

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show')
        ->middleware('role:admin,ventas,ruta');

    Route::resource('historyb', HistorybController::class)
        ->middleware('role:admin');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';