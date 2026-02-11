<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminMainController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductAttributController;
use App\Http\Controllers\Admin\ProductDiscountController;
use App\Http\Controllers\seller\SellerMainController;
use App\Http\Controllers\seller\SellerProductController;
use App\Http\Controllers\seller\SellerStoreController;
use App\Http\Controllers\customer\CustomerMainController;
use App\Http\Controllers\PPController;
use App\Http\Controllers\PPSubController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'verified', 'rolemanger:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
    Route::controller(AdminMainController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('admin');
    Route::get('/setting', 'setting')->name('admin.settings');
    Route::get('/manage/users', 'manage_users')->name('admin.manage.users');
    Route::get('/manage/stores', 'manage_stores')->name('admin.manage.stores');
    Route::get('/cart/history', 'cart_history')->name('admin.cart.history');
    Route::get('/order/history', 'order_history')->name('admin.order.history');
    });
    Route::controller(CategoryController::class)->group(function () {
    Route::get('/category/create', 'index')->name('category.create');
    Route::get('/category/manage', 'manage')->name('category.manage');
    });
     Route::controller(SubCategoryController::class)->group(function () {
     Route::get('/subcategory/create', 'index')->name('subcategory.create');
     Route::get('/subcategory/manage', 'manage')->name('subcategory.manage');
    });
     Route::controller(ProductController::class)->group(function () {
     Route::get('/product/manage', 'index')->name('product.manage');
     Route::get('/product/review/manage', 'manage')->name('product.review.manage');
    });
     Route::controller(ProductAttributController::class)->group(function () {
     Route::get('/productattribute/create', 'index')->name('productattribute.create');
     Route::get('/productattribute/manage', 'manage')->name('productattribute.manage');
     Route::get('/defaultattribute/create', 'attributeCreate')->name('defaultattribute.create');
     Route::get('/defaultattribute/manage', 'manage')->name('defaultattribute.manage');
     Route::post('/defaultattribute/store', 'store')->name('defaultattribute.store');
     Route::get('/defaultattribute/{id}', 'edit')->name('defaultattribute.edit');
     Route::put('/defaultattribute/update/{id}', 'update')->name('defaultattribute.update');
     Route::delete('/defaultattribute/{id}', 'destroy')->name('defaultattribute.destroy');
    });
     Route::controller(ProductDiscountController::class)->group(function () {
     Route::get('/discount/create', 'index')->name('discount.create');
     Route::get('/discount/manage', 'manage')->name('discount.manage');
    });
    Route::controller(PPController::class)->group(function () {
     Route::post('/category/store', 'store')->name('category.store');
     Route::get('/category/{id}', 'edit')->name('category.edit');
     Route::put('/category/update/{id}', 'update')->name('category.update');
     Route::delete('/category/{id}', 'destroy')->name('category.destroy');
    });
    Route::controller(PPSubController::class)->group(function () {
     Route::post('/subcategory/store', 'store')->name('subcategory.store');
     Route::get('/subcategory/{id}', 'edit')->name('subcategory.edit');
     Route::put('/subcategory/update/{id}', 'update')->name('subcategory.update');
     Route::delete('/subcategory/{id}', 'destroy')->name('subcategory.destroy');
    });
});
});

Route::middleware(['auth', 'verified', 'rolemanger:vendor'])->group(function () {
    Route::prefix('vendor')->group(function () {
    Route::controller(sellerMainController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('vendor');
    Route::get('/seller/order/history', 'setting')->name('seller.order.history');
    });
    Route::controller(SellerProductController::class)->group(function () {
    Route::get('/product/create', 'index')->name('vendor.product');
    Route::get('/product/manage', 'manage')->name('vendor.product.manage');
    });
     Route::controller(SellerStoreController::class)->group(function () {
     Route::get('/store/create', 'index')->name('vendor.store');
     Route::get('/store/manage', 'manage')->name('vendor.store.manage');
     Route::post('/store/store', 'store')->name('vendor.store.store');
     Route::get('/store/{id}', 'edit')->name('vendor.store.edit');
     Route::put('/store/update/{id}', 'update')->name('vendor.store.update');
     Route::delete('/store/{id}', 'destroy')->name('vendor.store.destroy');
    });
    
});
});

Route::middleware(['auth', 'verified', 'rolemanger:customer'])->group(function () {
    Route::prefix('user')->group(function () {
        Route::controller(CustomerMainController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::get('/order/history', 'history')->name('customer.history');
            Route::get('/setting/payment', 'payment')->name('customer.payment');
            Route::get('/affiliate', 'affiliate')->name('customer.affiliate');
            Route::get('/profile', 'profile')->name('customer.profile');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
