<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookApiController;

Route::prefix('books')->group(function () {
    Route::get('/', [BookApiController::class, 'index']);      
    Route::post('/', [BookApiController::class, 'store']);     
    Route::put('{id}', [BookApiController::class, 'update']);  
    Route::delete('{id}', [BookApiController::class, 'destroy']); 
});
