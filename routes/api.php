<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\DeliveryController;

Route::prefix('v1')->name('api.v1.')->group(function () {

    /* -------- Health -------- */
    Route::get('probe', fn () => response()->json(['ok' => true]))->name('probe');
    Route::get('ping',  fn () => response()->json(['pong' => true]))->name('ping');

    /* -------- Auth -------- */
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('register');
        Route::post('login',    [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('me', fn(\Illuminate\Http\Request $r) => $r->user())->name('me');
        });
    });

    /* -------- Panier -------- */
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/',               [CartController::class, 'show'])->name('show');
        Route::post('items',          [CartController::class, 'add'])->name('items.add');
        Route::patch('items/{item}',  [CartController::class, 'updateQty'])->name('items.update');
        Route::delete('items/{item}', [CartController::class, 'remove'])->name('items.remove');
    });

    /* -------- Produits -------- */
    Route::get('products',           [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

    Route::middleware(['auth:sanctum','role:ADMIN'])->group(function () {
        Route::post('products',                             [ProductController::class, 'store'])->name('products.store');
        Route::match(['put','patch'],'products/{product}',  [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}',                 [ProductController::class, 'destroy'])->name('products.destroy');
    });

    /* -------- Commandes (client authentifié) -------- */
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('orders/place',       [OrderController::class, 'place'])->name('orders.place');
        Route::get('orders/mine',         [OrderController::class, 'mine'])->name('orders.mine');
        Route::get('orders/{order}',      [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/pay', [PaymentController::class, 'pay'])->name('orders.pay');

        // 🔹 Annulation par le client (ou plus tard par ADMIN)
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');
    });

    /* -------- Commandes (staff/admin) -------- */
    Route::middleware(['auth:sanctum','role:ADMIN'])->group(function () {
        Route::get('orders',                          [OrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status',         [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('orders/{order}/assign-delivery', [DeliveryController::class, 'assign'])->name('orders.assign-delivery');
    });

    /* -------- LIVREUR : Mes livraisons -------- */
    Route::middleware('auth:sanctum')
        ->prefix('delivery')
        ->name('delivery.')
        ->group(function () {
            // Liste des commandes pour le livreur connecté (pour l’instant réutilise mine)
            Route::get('orders', [OrderController::class, 'mine'])
                ->name('orders.mine');

            // ✅ Route utilisée par l’app mobile : POST /v1/delivery/orders/{code}/status
            Route::post('orders/{order:code}/status', [OrderController::class, 'updateStatus'])
                  ->name('orders.update-status');

        });

    /* -------- Fallback -------- */
    Route::fallback(fn () => response()->json(['message' => 'Not Found'], 404))->name('fallback');
});
