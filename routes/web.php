<?php


use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::controller(ProductController::class)->prefix("product")->group(function(){
    Route::get('/','index')->name('product.index');
    Route::post('/store','store')->name('product.store');

});
  Route::get('/products', [ProductController::class, 'index'])->name('products.index');
