<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get( "/posts", [PostController::class, "index"]);
Route::post("/posts", [PostController::class, "store"]);
Route::put("/posts/{id}", [PostController::class, "update"]);

Route::group(["prefix"=> "/users"], function () { 
    Route::get( "/", [UserController::class, "index"]);
    Route::post("/", [UserController::class,"create"]);
    Route::put("/{id}", [UserController::class,"update"]);
    Route::delete("/{id}", [UserController::class,"delete"]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
