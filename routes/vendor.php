<?php

use App\Http\Controllers\Vendor\LoginController;
use App\Http\Controllers\Vendor\OrderController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\ProfileController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']], function () {

    Route::group(['prefix' => 'vendor', 'middleware' => 'auth:vendor'], function () {

        Route::get('/', [OrderController::class, 'dashboard'])->name('vendor.dashboard');
        Route::post('logout', [LoginController::class, 'logout'])->name('vendor.logout');

        Route::resource('products', ProductController::class, ['as' => 'vendor'])->except('show');

        Route::get('orders', [OrderController::class, 'index'])->name('vendor.orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('vendor.orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('vendor.orders.status');

        Route::get('profile', [ProfileController::class, 'edit'])->name('vendor.profile');
        Route::patch('profile', [ProfileController::class, 'update'])->name('vendor.profile.update');
    });
});

Route::group(['prefix' => 'vendor', 'middleware' => 'guest:vendor'], function () {
    Route::get('login', [LoginController::class, 'show_login_view'])->name('vendor.showlogin');
    Route::post('login', [LoginController::class, 'login'])->name('vendor.login');
});
