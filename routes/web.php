<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main.home');
})->name('main.home');
Route::get('/products', function () {
    return view('main.products');
})->name('main.products');
Route::get('/contact', function () {
    return view('main.contact');
})->name('main.contact');
