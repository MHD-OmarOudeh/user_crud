<?php

use App\Http\Controllers\BladeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
//    $post = Post::find(1)->load("categories");
//    return $post->categories->pluck('id')->toArray();
    // return route('ABC');
    return view('home');
})->name('home');

Route::get("test-123", [BladeController::class,"index"])->name("ABC");

// Posts CRUD routes
Route::resource('posts', PostController::class);
Route::resource('categories', CategoryController::class);
Route::resource('users', UserController::class);
// Legacy route for testing
// Route::get("test",function(){
//     $name = "pppppppp";
//     return view("welcome", ["name" => $name]);
// });
