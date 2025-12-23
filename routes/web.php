<?php

use App\Http\Controllers\CheckOutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\SpecificationController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'home'])->name('home');

Route::get('/specific/detail/{id}', [ProductController::class, 'detail'])->name('product.details');

Route::get('/auth/logout', [userController::class, 'logout'])->name('logout');

Route::middleware('isUser')->group(function(){    

    Route::get('/cart', [ProductController::class, 'showCart'])->name('cart.index');
    Route::post('/cart/add', [ProductController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update/{itemId}', [ProductController::class, 'updateQuantity'])->name('cart.update-quantity');
    Route::post('/cart/remove/{itemId}', [ProductController::class, 'removeItem'])->name('cart.remove-item');

    Route::prefix('/checkouts')->name('checkouts.')->group(function () {
        Route::post('/', [CheckOutController::class, 'store'])->name('store');
        Route::get('/{coId}/order', [CheckOutController::class, 'orderPage'])->name('order');
        Route::patch('/{coId}/order/status', [CheckOutController::class, 'updateStatusPayment'])->name('payment.status');
        Route::get('/{coId}/order/proff', [CheckOutController::class, 'proffPage'])->name('proffPage');
        Route::get('/{coId}/pdf', [CheckOutController::class, 'exportPdf'])->name('export_pdf');

    });
});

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
        Route::put('/deactivate/{id}', [ProductController::class, 'deactivate'])->name('deactivate');
        Route::put('/activate/{id}', [ProductController::class, 'activate'])->name('activate');
        Route::get('/trash', [ProductController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ProductController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ProductController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [ProductController::class, 'export'])->name('export');
    });

    Route::prefix('/stores')->name('stores.')->group(function () {
        Route::get('/index', [StoreController::class, 'index'])->name('index');
        Route::get('/create', [StoreController::class, 'create'])->name('create');
        Route::post('/store', [StoreController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [StoreController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [StoreController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [StoreController::class, 'destroy'])->name('delete');
        Route::get('/trash', [StoreController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [StoreController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [StoreController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [StoreController::class, 'export'])->name('export');
    });

    Route::prefix('/staffs')->name('staffs.')->group(function () {
        Route::get('/index', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [UserController::class, 'export'])->name('export');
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
        Route::get('/trash', [SpecificationController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [SpecificationController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [SpecificationController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [SpecificationController::class, 'export'])->name('export');
    });

    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/index', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
    });
});
