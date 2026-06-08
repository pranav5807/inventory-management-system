<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get(
    '/dashboard',
    [ProductController::class, 'dashboard']
);

Route::apiResource(
    'products',
    ProductController::class
);