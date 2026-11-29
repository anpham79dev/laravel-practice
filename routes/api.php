<?php

use App\Http\Controllers\RentalItemController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::apiResource('shops', ShopController::class);

Route::prefix('shops')->group(function() {
    Route::get('{shop}/rental-items', [RentalItemController::class, 'index']);
});
