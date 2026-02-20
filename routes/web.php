<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController; 
use App\Http\Controllers\Admin\ProductController;  
use App\Http\Controllers\Admin\TableController; 
use App\Http\Controllers\Admin\OrderController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Zampa Café & Burger)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/contacto', [PageController::class, 'contacto'])->name('contacto');

/*
|--------------------------------------------------------------------------
| SISTEMA DE CARRITO
|--------------------------------------------------------------------------
*/
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| RUTAS DE USUARIOS AUTENTICADOS (Clientes y Cocineros)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Perfil Común
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas de Checkout (Solo Clientes)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/validar', [CheckoutController::class, 'validarTipo'])->name('checkout.validar');
    Route::get('/checkout/mesas', [CheckoutController::class, 'mesas'])->name('checkout.mesas');
    Route::match(['get', 'post'], '/checkout/pago', [CheckoutController::class, 'pago'])->name('checkout.pago');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    
    // Historial de compras (Para el cliente personal)
    Route::get('/mis-pedidos', [PageController::class, 'misPedidos'])->name('mis-pedidos');

    // 👨‍🍳 PANEL DE COCINA (NUEVO: Para que el cocinero vea los pedidos en preparación)
    Route::get('/cocina', [OrderController::class, 'cocina'])->name('cocina.index');
});

/*
|--------------------------------------------------------------------------
| RUTAS ADMINISTRATIVAS (Panel Zampa - Solo Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/home', function() { return redirect()->route('admin.dashboard'); })->name('dashboard'); 

    // Gestión de Usuarios
    Route::get('/users', [DashboardController::class, 'users'])->name('admin.users.index');
    Route::get('/users/create', [DashboardController::class, 'createUser'])->name('admin.users.create'); 
    Route::post('/users', [DashboardController::class, 'storeUser'])->name('admin.users.store'); 
    Route::get('/users/{id}/edit', [DashboardController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [DashboardController::class, 'update'])->name('admin.users.update');

    // Gestión de Pedidos Completa
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::post('/orders/{id}/update', [OrderController::class, 'updateStatus'])->name('admin.orders.update');

    // Gestión de Categorías
    Route::resource('categories', CategoryController::class)->names('admin.categories');

    // Gestión de Productos
    Route::resource('products', ProductController::class)->names('admin.products');

    // Gestión de Mesas
    Route::resource('tables', TableController::class)->names('admin.tables');
    Route::post('tables/{id}/toggle', [TableController::class, 'toggleStatus'])->name('admin.tables.toggle');
});

require __DIR__.'/auth.php';