<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

// Ruta de inicio (redirige al Dashboard)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ========================================
// RUTAS PROTEGIDAS (requieren autenticación)
// ========================================
Route::middleware(['auth'])->group(function () {

    // 📊 DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 📦 PRODUCTOS (CRUD completo)
    Route::resource('products', ProductController::class);
    Route::get('products/exportar', [ProductController::class, 'exportCsv'])->name('products.export');

    // ✅ RUTAS DE STOCK (CORREGIDAS)
    Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    Route::get('products/high-stock', [ProductController::class, 'highStock'])->name('products.high-stock');
    Route::get('products/filter-stock', [ProductController::class, 'filterByStock'])->name('products.filter-stock');

    // 🏷️ CATEGORÍAS (CRUD completo)
    Route::resource('categorias', CategoryController::class);

    // 📦 MOVIMIENTOS DE STOCK
    Route::get('/movimientos', [StockMovementController::class, 'index'])->name('movimientos.index');
    Route::get('/movimientos/entrada', [StockMovementController::class, 'createEntrada'])->name('movimientos.entrada');
    Route::get('/movimientos/salida', [StockMovementController::class, 'createSalida'])->name('movimientos.salida');
    Route::post('/movimientos', [StockMovementController::class, 'store'])->name('movimientos.store');

});

// ========================================
// RUTAS DE AUTENTICACIÓN
// ========================================
require __DIR__ . '/auth.php';

// AGREGAR AL FINAL DEL ARCHIVO (fuera del middleware)
Route::get('/stock-bajo', [ProductController::class, 'lowStock'])->name('stock.bajo');
Route::get('/stock-alto', [ProductController::class, 'highStock'])->name('stock.alto');