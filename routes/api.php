<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/api-service', function() {
    return response()->json([
        'message' => 'assamualaikum api`'
    ]);
});

Route::apiResource('/students', StudentController::class);
Route::apiResource('/book', BookController::class);
Route::apiResource('/product', ProductController::class);
