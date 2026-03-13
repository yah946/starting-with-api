<?php

use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\Auth\LogoutController;
use App\Http\Controllers\API\Auth\RegisterController;
use App\Http\Controllers\API\Auth\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/tests', function (Request $request) {
    return response()->json(['msg'=>'tst endpoint']);
});

Route::middleware('guest')->group(function(){
    Route::post('login',LoginController::class)->name('login');
    Route::post('register', RegisterController::class)->name('register');
});

Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('logout',LogoutController::class)->name('logout');
    Route::get('me',[ProfileController::class,'index']);
    Route::put('me',[ProfileController::class,'update']);
    Route::put('me/password',[ProfileController::class,'changePassword']);
    Route::delete('me',[ProfileController::class,'delete']);
    
});