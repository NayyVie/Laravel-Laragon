<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use PHPUnit\TextUI\XmlConfiguration\UpdateSchemaLocation;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', [ProductController::class, 'index']);

Route::post('/product', [ProductController::class, 'store'])->name("product.store");
Route::put('/product/{id}', [ProductController::class, 'update'])->name("product.update");
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name("product.destroy");