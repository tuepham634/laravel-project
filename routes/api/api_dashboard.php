<?php

use Illuminate\Support\Facades\Route;


Route::middleware(['jwt.custom', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Welcome Admin']);
    });
});