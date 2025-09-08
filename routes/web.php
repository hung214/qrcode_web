<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\QueryController;

Route::resource('product', ProductController::class);
Route::resource('scan', ScanController::class);
Route::resource('query', QueryController::class);

// 要有幾個頁面
// 1.增加商品與庫存列表
// 2.條碼掃碼頁面
// 3.查詢頁面
// Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
// Route::get('/product', ['ProductController','@index']);
// Route::get('/scan', ['ScanController','@index']);
// Route::get('/query', ['QueryController','@index']);
