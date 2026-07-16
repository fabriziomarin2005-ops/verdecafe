<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Product;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminOrderController;
Route::get('/', function () {

    $productos = Product::with('category')
        ->where('is_active', true)
        ->where('stock', '>', 0)
        ->latest()
        ->take(8)
        ->get();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'productos' => $productos,
    ]);
})->name('catalogo');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/checkout/process', [OrderController::class, 'store'])->name('checkout.process');
Route::get('/checkout', function () {
    return Inertia::render('Checkout');
})->name('checkout.page');
//Route::get('/producto/{slug}', [ProductController::class, 'show'])->name('producto.show');
Route::get('/producto/{slug}', [ProductController::class, 'showPublic'])->name('producto.show');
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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
