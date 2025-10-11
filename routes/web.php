<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionDetailController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishedProductController;
use Illuminate\Support\Facades\Route;

route::get('/', [HomeController::class,'index'])->name('home');
route::get('/about-us', [HomeController::class,'aboutUs']);

route::get('/contact-us', [HomeController::class,'contactUs']);

route::get('/login', [LoginController::class,'index'])->name("login");
route::post('/login', [LoginController::class,'store'])->name("login.store");
route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

route::resource('wishlist', WishedProductController::class)->parameters(['wishlist' => 'wishedProduct'])->middleware("auth");

route::post('transaction-update', [TransactionController::class, "transactionUpdate"])->name("transaction-update")->middleware("auth");


route::middleware('auth')->group(function () {
    route::resource('transaction', TransactionController::class);
    route::get('/transaction-all', [TransactionController::class, 'showAll'])->name('transaction.all');

    route::post('transaction-receipt', [TransactionController::class, "printReceipt"])->name("transaction.receipt");
    route::resource('transaction-detail', TransactionDetailController::class);

    route::get('/user', [UserController::class, 'index'])->name('user.index');
    route::put('/user', [UserController::class, 'update'])->name('user.update');
    route::get('order-list', [TransactionController::class, "order"])->name("order-list");

    route::post('order-list', [TransactionController::class, "store"])->name("order-list.store");

});


route::post('/send-message', [HomeController::class, 'sendMessage'])->middleware('throttle:20,1');
