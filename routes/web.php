<?php

use App\Http\Controllers\PromoController;
use App\Http\Controllers\SpecificationController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'home'])->name('home');

Route::get('/specific/detail/{id}', [ProductController::class, 'detail'])->name('product.details');

Route::get('/auth/logout', [userController::class, 'logout'])->name('logout');

Route::middleware('isGuest')->group(function () {
    // hanya user yang belum login (guest) bisa akses signup & login
    Route::get('/auth/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/auth/signup', function () {
        return view('auth.signup');
    })->name('signup');

    Route::post('/auth/signup', [UserController::class, 'register'])->name('signup.send_data');
    Route::post('/auth/login', [UserController::class, 'authentication'])->name('auth');
});

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    // tambahkan route yang hanya bisa diakses admin di sini
    // route untuk admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('/products')->name('products.')->group(function () {
        Route::get('/index', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('delete');
    });

    Route::prefix('/stores')->name('stores.')->group(function () {
        Route::get('/index', [StoreController::class, 'index'])->name('index');
        Route::get('/create', [StoreController::class, 'create'])->name('create');
        Route::post('/store', [StoreController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [StoreController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [StoreController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [StoreController::class, 'destroy'])->name('delete');
    });

    Route::prefix('/staffs')->name('staffs.')->group(function () {
        Route::get('/index', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
    });
});

Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function () {

    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    Route::prefix('/specifications')->name('specifications.')->group(function () {
        Route::get('/index', [SpecificationController::class, 'index'])->name('index');
        Route::get('/create', [SpecificationController::class, 'create'])->name('create');
        Route::post('/store', [SpecificationController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [SpecificationController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [SpecificationController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [SpecificationController::class, 'destroy'])->name('delete');
    });

    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/index', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
    });
});
