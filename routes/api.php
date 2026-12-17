<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AuthorbookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//Book CRUD oprations
Route::get('/books',[BookController::class,'index']);
Route::post('/books',[BookController::class,'store']);
Route::get('/books/{id}',[BookController::class,'show']);
Route::put('/books/{id}',[BookController::class,'update']); 
Route::delete('/books/{id}',[BookController::class,'destroy']); 
//Author CRUD oprations
Route::get('/authers',[AuthorController::class,'index']);
Route::post('/authers',[AuthorController::class,'store']);
Route::get('/authers/{id}',[AuthorController::class,'show']);
Route::post('/authers/{id}',[AuthorController::class,'update']); 
Route::delete('/authers/{id}', [AuthorController::class, 'destroy']);
//Relationship operations
Route::get('/authors/{id}/books',[AuthorbookController::class,'index']);
Route::post('/authors/{id}/books',[AuthorbookController::class,'store']);
Route::get('/books/{id}/author',[AuthorbookController::class,'show']);
Route::put('/books/{id}/author',[AuthorbookController::class,'update']);
Route::delete('/books/{id}/author',[AuthorbookController::class,'destroy']);
//Category CRUD Operations
Route::get('/categories',[CategoryController::class,'index']);
Route::post('/categories',[CategoryController::class,'store']);
Route::get('/categories/{id}',[CategoryController::class,'show']);
Route::put('/categories/{id}',[CategoryController::class,'update']);
Route::delete('/categories/{id}',[CategoryController::class,'destroy']);
//Many To Many Opereations
Route::post('/books/{id}/categories',[BookCategoryController::class,'attach']);
Route::delete('/books/{id}/categories',[BookCategoryController::class,'detach']);
Route::put('/books/{id}/categories',[BookCategoryController::class,'sync']);
Route::patch('/books/{id}/categories',[BookCategoryController::class,'syncWithoutDetaching']);
Route::post('/books/{id}/categories',[BookCategoryController::class,'toggle']);
//Authn operation
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
