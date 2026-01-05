<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes(['register'=>true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', [CategoryController::class, 'MainPage']);
Route::get('/reviews', [CategoryController::class, 'reviews'])->name('reviews');
Route::get('/category', [CategoryController::class, 'GetAllCategoryWithProducts']);
Route::post('/store_review', [CategoryController::class, 'store_review']);


Route::get('/product/{catid?}', [ProductController::class, 'GetCategoryProducts'])->name('products');

Route::get('/add_product', [ProductController::class, 'add_product']) ->middleware('auth');

Route::get('/edit/{productid?}', [ProductController::class, 'edit'])->name('edit')->middleware('auth');

Route::post('/update_product/{id}', [ProductController::class, 'update_product'])->name('update_product');

Route::get('/single_product/{product_id}', [ProductController::class, 'show_product']);

Route::post('/store_product', [ProductController::class, 'store_product']);

Route::delete('/remove_product/{id}', [ProductController::class, 'destroy'])->name('remove_product');

Route::post('/search', [ProductController::class, 'search'])->name('search');


Route::get('/productsTable', [ProductController::class, 'productsTable'])->name('products.table');

Route::get('/addProductImage/{product_id}', [ProductController::class, 'addProductImage'])->name('addProductImage');

Route::delete('/removeProductImage/{id}', [ProductController::class, 'removeProductImage'])->name('removeProductImage');

Route::post('/addProductImage/store_product_images', [ProductController::class, 'store_product_images'])->name('store_image');


Route::get('/categoriesTable', [CategoryController::class, 'categoriesTable'])->name('categoriesTable');

Route::get('/cart', [CartController::class, 'cart']) ->middleware('auth');



Route::get('/deleteItem/{cart_id}', [CartController::class, 'deleteItem']) ->middleware('auth');


Route::get('/addToCart/{productId}', [CartController::class, 'AddToCart'])->middleware('auth');
Route::post('/cart/update/{cartId}', [CartController::class, 'updateQuantity'])
    ->name('cart.update')
    ->middleware('auth');

Route::get('/complete_order', [CartController::class, 'complete_order']) ->middleware('auth');
Route::get('/previous_order', [CartController::class, 'previous_order']) ->middleware('auth');
Route::post('/store_order', [CartController::class, 'store_order'])->name('store_order');
