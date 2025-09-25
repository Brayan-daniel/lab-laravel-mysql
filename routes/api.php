<?php

use App\Http\Controllers\CatController;
use App\Http\Controllers\DogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/cats', [CatController::class, 'index']);       
Route::get('/cats/{id}', [CatController::class, 'show']);   
Route::post('/cats', [CatController::class, 'store']);      
Route::put('/cats/{id}', [CatController::class, 'update']); 
Route::delete('/cats/{id}', [CatController::class, 'destroy']); 


Route::get('/cats-all', [CatController::class, 'get']);     


Route::get('/dogs', [DogController::class, 'index']);       
Route::get('/dogs/{id}', [DogController::class, 'show']);   
Route::post('/dogs', [DogController::class, 'store']);      
Route::put('/dogs/{id}', [DogController::class, 'update']); 
Route::delete('/dogs/{id}', [DogController::class, 'destroy']); 


Route::get('/dogs-all', [DogController::class, 'get']);     
