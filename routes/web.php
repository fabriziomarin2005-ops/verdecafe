<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminOrderController;

/*
 * Rutas Públicas de la Tienda.
 * La ruta raíz delega la lógica de filtrazdo y consulta al PrœoductController.
 */
Route::get('/', [ProductController::class, 'index'])->name('catalogo');
Route::get('/producto/{slug}', [ProductController::class, 'showPublic'])->name('producto.show');

/*
 * Rutas de Checkout.
 */
Route::get('/checkout', function () {
    return Inertia::render('Checkout');
})->name('checkout.page');

Route::post('/checkout/process', [OrderController::class, 'store'])->name('checkout.process');

/*
 * Rutas de Administración.
 * Aisladas bajo el middleware 'admin' para proteger el panel de control.
 */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return inertia('Admin/Dashboard');
    })->name('dashboard');

    Route::get('/ordenes', [AdminOrderController::class, 'index'])->name('orders');
    Route::patch('/ordenes/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/categorias', function () {
        return Inertia::render('Admin/CategoriasAdmin');
    })->name('categorias');

    Route::get('/productos', function () {
        return Inertia::render('Admin/ProductosAdmin');
    })->name('products');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
});

/*
 * Rutas de Usuario y Perfil.
 */
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
