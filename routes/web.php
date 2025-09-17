<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionDetailController;
use App\Http\Controllers\WishedProductController;
use Illuminate\Support\Facades\Route;

route::get('/', [HomeController::class,'index'])->name('home');
route::get('/about-us', [HomeController::class,'aboutUs']);

route::get('/contact-us', [HomeController::class,'contactUs']);

route::get('/login', [LoginController::class,'index'])->name("login");
route::post('/login', [LoginController::class,'store'])->name("login.store");
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

route::resource('wishlist', WishedProductController::class)->parameters(['wishlist' => 'wishedProduct'])->middleware("auth");
route::resource('transaction-detail', TransactionDetailController::class)->middleware("auth");

route::post('/send-message', [HomeController::class, 'sendMessage'])->middleware('throttle:20,1');
