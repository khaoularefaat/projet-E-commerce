<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckUserType;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductInquiryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('inquiries',ProductInquiryController::class);

Route::resource('reviews',ReviewController::class);

Route::resource('blogs',BlogController::class);

Route::resource('contacts',ContactController::class);

Route::resource('orders',OrderController::class);

Route::resource('checkouts',CheckoutController::class);

Route::resource('users', UserController::class);

Route::resource('categories', CategoryController::class);

Route::resource('products', ProductController::class);
Route::get('/products/{category}/create', [ProductController::class, 'create'])
     ->name('products.create');

Route::resource('carts', CartController::class);
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::resource('wishlists',WishlistController::class);
Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

Route::resource('compares', CompareController::class);
Route::get('/compare/remove/{id}', [CompareController::class, 'remove'])->name('compare.remove');


Route::get('/add-product', [ProductController::class, 'create'])
    ->middleware(['auth', 'verified', CheckUserType::class . ':seller'])
    ->name('add-product'); 


Route::post('/add-product', [ProductController::class, 'store'])
    ->middleware(['auth', 'verified', CheckUserType::class . ':seller'])
    ->name('add-product.store'); 



Route::get('/welcome', function () {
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
