<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\PopularPostController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');

// Category listing with optional `nim` query parameter to determine parity
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// List posts for a category and show post detail
Route::get('/categories/{category}/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// Writers
Route::get('/writers', [WriterController::class, 'index'])->name('writers.index');
Route::get('/writers/{id}', [WriterController::class, 'show'])->name('writers.show');

// Popular posts
Route::get('/popular', [PopularPostController::class, 'index'])->name('popular');
