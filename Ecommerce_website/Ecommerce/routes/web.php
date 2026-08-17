<?php

use App\Http\Controllers\Frontend\DokanController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/product/{slug}', [PageController::class, 'productDetail'])->name('product.detail');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'policy'])->name('policy');

Route::get('/dokan-register', [DokanController::class, 'index'])->name('dokan.index');
Route::post('/dokan-register', [DokanController::class, 'store'])->name('dokan.store');
