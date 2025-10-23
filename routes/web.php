<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Products;
use App\Livewire\Suppliers;
use App\Livewire\Orders;

Route::get('/', Home::class)->name('home');
Route::get('/products', Products::class)->name('products');
Route::get('/suppliers', Suppliers::class)->name('suppliers');
Route::get('/orders', Orders::class)->name('orders');

Route::get('/', function () {
    return view('welcome');
});
