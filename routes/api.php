<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;



Route::get('/posts', [PostController::class, 'index']);        
Route::get('/posts/{id}', [PostController::class, 'show']);    


Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']); 
    Route::post('/login', [AuthController::class, 'login']);      
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']); 
         
    });

    Route::prefix('posts')->group(function () {
        Route::post('/', [PostController::class, 'store']);        
        Route::put('/{id}', [PostController::class, 'update']);    
        Route::delete('/{id}', [PostController::class, 'destroy']); 
    });
});