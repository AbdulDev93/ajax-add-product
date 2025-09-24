<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;



Route::get('login', [UserController::class, 'loginView'])->name('login');
Route::get('regisration', [UserController::class, 'regisrationView'])->name('regisration');
Route::post('UserAdd', [UserController::class, 'UserAdd'])->name('UserAdd');
Route::post('UserLogin', [UserController::class, 'UserLogin'])->name('UserLogin');
Route::post('logout', [UserController::class, 'logout'])->name('logout');

// Dashboard   
Route::get('Dashboard', [UserController::class, 'DashboardF'])->name('Dashboard');


// Products Said
Route::get('productsiad', [ProductController::class, 'productsiad'])->name('productsiad');
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');