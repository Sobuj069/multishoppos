<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Protected API endpoints (requires Sanctum authentication + tenant/branch isolation)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ApiController::class, 'products']);
    Route::get('/categories', [ApiController::class, 'categories']);
    Route::get('/brands', [ApiController::class, 'brands']);
    Route::get('/customers', [ApiController::class, 'customers']);
    Route::get('/suppliers', [ApiController::class, 'suppliers']);
});
