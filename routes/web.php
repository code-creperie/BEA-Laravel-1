<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;

Route::get('/', [HomeController::class, 'index'])->name("home.index");
Route::get('/about', [HomeController::class, 'about'])->name("home.about");
Route::get('/books', [BookController::class, 'index'])->name("book.index");
Route::get('/books/{id}', [BookController::class, 'show'])->name("book.show");
