<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

route::get('/', [HomeController::class,'index']);

route::get('/about-us', [HomeController::class,'aboutUs']);

route::get('/contact-us', [HomeController::class,'contactUs']);

Route::post('/send-message', [HomeController::class, 'sendMessage'])
    ->middleware('throttle:20,1');