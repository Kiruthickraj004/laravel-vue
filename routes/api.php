<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

// Route::get('/tasks',function(){
//     return [["id" => 1,"name" => "kira"],["id" => 2,"name" => "kiruthickraj"],];
// });

//Auth
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/get',[AuthController::class,'get']);
});

//Task
Route::middleware('auth:sanctum')->group(function(){
Route::get('/tasks',[TaskController::class,'index']);
Route::post('/tasks',[TaskController::class,'store']);
Route::delete('/tasks/{id}',[TaskController::class,'destroy']);
Route::put('/tasks/{id}', [TaskController::class, 'update']);
});