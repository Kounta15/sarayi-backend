<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;

// ADMIN
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController   as AdminOrderController;
use App\Http\Controllers\Admin\DeliveryController as AdminDeliveryController;
use App\Http\Controllers\Admin\SettingController  as AdminSettingController;
use App\Http\Controllers\Admin\KitchenController  as AdminKitchenController;

// CLIENT / PUBLIC
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\OrderTrackController;

/*
|--------------------------------------------------------------------------
| Zone PUBLIQUE
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::get('/__ping', fn () => 'web.php LOADED')->name('__ping');

/*
|--------------------------------------------------------------------------
| Panier (publique, stocké en session)
|--------------------------------------------------------------------------
*/
Route::post('/cart/add',    [CartController::class, 'add'])->name('cart.add');
Route::get('/cart',         [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Espace CLIENT (protégé)
|--------------------------------------------------------------------------
*/
Route::middleware(['web','auth'])->group(function () {

    // liste des commandes du client connecté
    Route::get('/mes-commandes', [OrderTrackController::class, 'index'])
        ->name('client.orders.index');

    // checkout
    Route::get('/checkout',  [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');

    // suivi d'une commande par code
    Route::get('/orders/{code}', [OrderTrackController::class, 'show'])->name('orders.track');
});

/*
|--------------------------------------------------------------------------
| Dashboard “intelligent”
| - Admin connecté  -> admin.dashboard
| - Sinon           -> menu
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $u = auth()->user();
    if ($u && method_exists($u, 'hasRole') && $u->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('menu');
})->middleware(['web','auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Espace ADMIN (protégé par rôle)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['web','auth','role:admin'])   // <= important: guard web
    ->group(function () {

        Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
        Route::get('/whoami', function () {
    $u = auth()->user();
    return [
        'authenticated' => (bool) $u,
        'email' => $u?->email,
        'roles' => $u?->getRoleNames(),
        'guard_in_model' => property_exists($u ?? new stdClass, 'guard_name') ? $u->guard_name : null,
        'permission_default_guard' => config('permission.defaults.guard'),
    ];
             })->middleware(['web','auth:web']);


        // Produits
        Route::resource('products', AdminProductController::class)
            ->except(['show'])
            ->names('products');

        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])
            ->name('products.toggle');

        // Commandes
        Route::get('orders',                  [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}',          [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');


        // Clients (placeholder)
        Route::view('/clients', 'admin.clients.index')->name('clients.index');

        // Livreurs
        Route::resource('livreurs', AdminDeliveryController::class)
            ->only(['index','store','destroy'])
            ->names('livreurs');

        // Paramètres
        Route::get('settings',  [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Cuisine (KDS)
        Route::prefix('cuisine')->as('kitchen.')->group(function () {
            Route::get('/',                [AdminKitchenController::class, 'index'])->name('index');
            Route::post('/{order}/start',  [AdminKitchenController::class, 'start'])->name('start');
            Route::post('/{order}/ready',  [AdminKitchenController::class, 'ready'])->name('ready');
            Route::post('/{order}/assign', [AdminKitchenController::class, 'assign'])->name('assign');
        });
    });
    // AVANT
// Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

// APRÈS : bind sur la colonne `code`
Route::get('orders/{order:code}', [AdminOrderController::class, 'show'])
    ->name('orders.show');


/*
|--------------------------------------------------------------------------
| Profil (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware(['web','auth'])->group(function () {
    Route::get('/profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Paiements (sandbox)
|--------------------------------------------------------------------------
*/
Route::get('/pay/{payment}', [PaymentController::class,'start'])->name('payments.start');
Route::get('/pay/{payment}/simulate/success', [PaymentController::class,'simulateSuccess'])->name('payments.sim.success');
Route::get('/pay/{payment}/simulate/fail',    [PaymentController::class,'simulateFail'])->name('payments.sim.fail');

/*
|--------------------------------------------------------------------------
| Auth scaffolding
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
