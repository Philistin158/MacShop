<?php

use Illuminate\Support\Facades\Route;

// Import des contrôleurs Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrder;

// Import des contrôleurs Client
use App\Http\Controllers\Client\ShopController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\OrderController as ClientOrder;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;

// Profil commun
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('shop.product');

// Panier
// --- Section Panier ---
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'view'])->name('index'); // view() est le nom dans votre contrôleur
    Route::post('/add', [CartController::class, 'add'])->name('add'); // Route simple sans {product}
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/remove', [CartController::class, 'remove'])->name('remove');
});

/*
|--------------------------------------------------------------------------
| REDIRECTION APRÈS AUTHENTIFICATION (Route dashboard générique)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('client.dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROUTES CLIENT (Protégées par le middleware 'client')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'client'])
    ->prefix('customer') // Changé pour éviter toute confusion avec le nom de route
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');
        Route::get('/orders', [ClientDashboard::class, 'orders'])->name('orders');
        Route::get('/checkout', [ClientOrder::class, 'checkout'])->name('checkout');
        Route::post('/order/place', [ClientOrder::class, 'store'])->name('order.place');
    });

/*
|--------------------------------------------------------------------------
| ROUTES ADMIN (Protégées par le middleware 'admin')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // CRUD
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);

        // Commandes
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [AdminOrder::class, 'index'])->name('index');
            Route::get('/{id}', [AdminOrder::class, 'show'])->name('show');
            Route::post('/{id}/status', [AdminOrder::class, 'updateStatus'])->name('updateStatus');
        });
    });

/*
|--------------------------------------------------------------------------
| PROFIL COMMUN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';