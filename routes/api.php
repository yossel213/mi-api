<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Health check
Route::get('/health', fn() => response()->json([
    'status'    => 'ok',
    'timestamp' => now()->toISOString(),
    'version'   => '1.0.0',
]));

// CRUD de Productos
Route::apiResource('products', ProductController::class);
