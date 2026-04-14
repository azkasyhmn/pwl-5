<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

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
