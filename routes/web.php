<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookshelfController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('layout');
});

Route::get('/detail', function () {
    return view('detail');
});

Route::get('/category', function () {
    return view('category');
});

Route::get('/dashboard', function () {
    $user = User::first();
    return view('dashboard', compact('user'));
});

Route::resource('bookshelfs', BookshelfController::class);
Route::resource('categories', CategoryController::class);
Route::resource('books', BookController::class);
Route::get('/books/export-excel', [BookController::class, 'exportExcel'])->name('books.export-excel');
Route::get('/books/export-pdf', [BookController::class, 'exportPdf'])->name('books.export-pdf');
Route::post('/books/import', [BookController::class, 'importExcel'])->name('books.import');
