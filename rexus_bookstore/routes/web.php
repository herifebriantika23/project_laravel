<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PublisherController;
use Illuminate\Support\Facades\Route;

// Halaman login default
Route::get('/', fn() => view('auth.login'))->name('login');

// Halaman Auth tambahan
Route::view('/register', 'auth.register')->name('register');
Route::view('/password', 'auth.password')->name('password');

// Dashboard utama
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Redirect menu sidebar
Route::redirect('/book', '/books');
Route::redirect('/category', '/categories');
Route::redirect('/publisher', '/publishers');

// Buku
Route::get('/books/{book}/delete', [BookController::class, 'confirmDelete'])->name('books.delete');
Route::resource('books', BookController::class);

// Kategori
Route::get('/categories/{category}/delete', [CategoryController::class, 'delete'])->name('categories.delete');
Route::resource('categories', CategoryController::class);

// Penerbit
Route::get('/publishers/{publisher}/delete', [PublisherController::class, 'delete'])->name('publishers.delete');
Route::resource('publishers', PublisherController::class);

