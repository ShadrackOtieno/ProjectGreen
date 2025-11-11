<?php

use App\Http\Middleware\AuthAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/account-dashboard', [App\Http\Controllers\UserController::class, 'index'])->name('user.index');
});

Route::middleware(['auth',AuthAdmin::class])->group(function () {
    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/brands', [App\Http\Controllers\AdminController::class, 'brands'])->name('admin.brands');
    Route::get('/admin/brand/add', [App\Http\Controllers\AdminController::class, 'add_brand'])->name('admin.brand.add');
    Route::post('/admin/brand/store', [App\Http\Controllers\AdminController::class, 'brand_store'])->name('admin.brand.store');
});