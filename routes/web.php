<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishedProductController;
use Illuminate\Support\Facades\Route;

route::get('/', [HomeController::class,'index']);

route::get('/about-us', [HomeController::class,'aboutUs']);

route::get('/contact-us', [HomeController::class,'contactUs']);

route::get('/wishlist', [ProductController::class,'wishlist']);
route::resource('wishlist', WishedProductController::class)->middleware("auth");

route::post('/send-message', [HomeController::class, 'sendMessage'])->middleware('throttle:20,1');
