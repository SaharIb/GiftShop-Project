<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // هذا السطر هو الأهم!

Route::get('/', [ProductController::class, 'index']);
Route::resource('products', ProductController::class);
Route::get('/', [ProductController::class, 'index']);