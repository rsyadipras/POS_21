<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KategoriController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::prefix('category')->group(function() {
    Route::get('/food-beverages', [ProductsController::class, 'foodBeverages'])->name('food-beverages');
    Route::get('/beauty-health', [ProductsController::class, 'beautyHealth'])->name('beauty-health');
    Route::get('/home-care', [ProductsController::class, 'homeCare'])->name('home-care');
    Route::get('/baby-kid', [ProductsController::class, 'babyKid'])->name('baby-kid');
});
Route::get('/user/{id}/name/{name}', [UserController::class, 'index'])->name('user');
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan');

Route::get('/level', [LevelController::class, 'index']); // modifikasi membuat route levelController

Route::get('/kategori', [KategoriController::class, 'index']); // modifikasi membuat route kategoriController

Route::get('/user', [UserController::class, 'index']); // modifikasi membuat route userController