<?php

use App\Http\Controllers\AutherController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/books',[BookController::class,'index']);
Route::post('/books',[BookController::class,'store']);
Route::get('/books/{id}',[BookController::class,'show']);
Route::put('/books/{id}',[BookController::class,'update']); 
Route::delete('/books/{id}',[BookController::class,'destroy']); 
Route::get('/authers',[AutherController::class,'index']);
Route::post('/authers',[AutherController::class,'store']);
Route::get('/authers/{id}',[AutherController::class,'show']);
Route::post('/authers/{id}',[AutherController::class,'update']); 
Route::delete('/authers/{id}', [AutherController::class, 'destroy']);
Route::get('/authers/{name}/books', [AutherController::class, 'books']);
Route::get('/books/{id}/auther', [BookController::class, 'auther']);