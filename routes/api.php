<?php

// use Illuminate\Http\Request;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::apiResource('baskets',BasketController::class);
Route::apiResource('baskets.items',ItemController::class)->shallow()->scoped();
Route::post('baskets/{basket}/checkout',[BasketController::class,'checked_out']);
