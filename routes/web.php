<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\UserCartController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\User\UserProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';







Route::get('/', function () {
    return view('welcome');
});
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentification
    Route::get('login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.post');
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');

    // Zone protégée
    // Route::middleware('auth:admin')->group(function () {//
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Ressources
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('promotions', PromotionController::class);
        Route::resource('orders', OrderController::class)->only(['index', 'show']);

        // Actions supplémentaires
        Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('products/images/{image}/set-main', [ProductController::class, 'setMainImage'])->name('products.images.set-main');
        Route::delete('products/images/{image}', [ProductController::class, 'deleteImage'])->name('products.images.destroy');
    // });
});


 // commentaires des utilisateurs


    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');

// routes/web.php

// Routes publiques
Route::get('/', [UserProductController::class, 'index'])->name('home');
Route::get('/products/all', [UserProductController::class, 'allproducts'])->name('user.products.index');

Route::get('/categories/{category}', [UserProductController::class, 'byCategory'])->name('user.products.by_category');
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('user.products.show');


// Routes authentifiées
Route::prefix('user')->name('user.')->group(function () {
    // Panier
    Route::get('/cart', [UserCartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [UserCartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{product}', [UserCartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{product}', [UserCartController::class, 'remove'])->name('cart.remove');

    // Commandes
    Route::post('/orders', [UserOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/confirmation/{order}', [UserOrderController::class, 'confirmation'])->name('orders.confirmation');
});




Auth::routes();
// routes/web.php
Route::middleware('auth')->group(function() {
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');
});



Route::group(['middleware' => ['auth', 'verified']], function() {

    Route::prefix('cart')->group(function() {
        Route::get('checkout', [UserCartController::class, 'checkout'])->name('user.cart.checkout');
        Route::post('place-order', [UserCartController::class, 'placeOrder'])->name('user.cart.place-order');
    });
});



//  end ecommerce route section starting presentation entreprise Secrion










