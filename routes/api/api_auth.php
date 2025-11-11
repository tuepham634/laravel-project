<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);
Route::get('/test-cloudinary', function() {
    dd(config('cloudinary.cloud_name'), config('cloudinary.api_key'), config('cloudinary.api_secret'), config('cloudinary.url'));
});
Route::get('/check-auth', [AuthController::class, 'checkAuth']);

Route::middleware('jwt.custom')->group(function(){
    //tài khoản
    Route::post('/logout', [AuthController::class,'logout']);
    Route::post('/refresh', [AuthController::class,'refresh']);
    Route::get('/profile', [AuthController::class,'profile']);
    Route::patch('/profile/update', [AuthController::class,'updateProfile']);
    Route::post('/profile/change-password', [AuthController::class, 'changePassword']);

    
});
