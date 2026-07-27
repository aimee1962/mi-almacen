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
    Route::resource('productos', ProductController::class);
    Route::get('/productos/exportar', [ProductController::class, 'exportCsv'])->name('productos.export');

    // 🏷️ CATEGORÍAS (CRUD completo)
    Route::resource('categorias', CategoryController::class);

    // 📦 MOVIMIENTOS DE STOCK (Nuevo módulo)
    Route::get('/movimientos', [StockMovementController::class, 'index'])->name('movimientos.index');
    Route::get('/movimientos/entrada', [StockMovementController::class, 'createEntrada'])->name('movimientos.entrada');
    Route::get('/movimientos/salida', [StockMovementController::class, 'createSalida'])->name('movimientos.salida');
    Route::post('/movimientos', [StockMovementController::class, 'store'])->name('movimientos.store');

    Route::get('/productos/{id}', [ProductController::class, 'show'])->name('productos.show');

});

// ========================================
// RUTAS DE AUTENTICACIÓN (generadas por Breeze)
// ========================================
require __DIR__ . '/auth.php';