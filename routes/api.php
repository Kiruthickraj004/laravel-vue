<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Route::get('/tasks',function(){
//     return [["id" => 1,"name" => "kira"],["id" => 2,"name" => "kiruthickraj"],];
// });

Route::get('/tasks',[TaskController::class,'index']);
Route::post('/tasks',[TaskController::class,'store']);
Route::delete('/tasks/{id}',[TaskController::class,'destroy']);