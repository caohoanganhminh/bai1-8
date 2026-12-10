<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryProduct;
use App\Http\Controllers\MyController;
use App\Http\Controllers\PostController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/test', [MyController::class, 'testView'])->name('test');
Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
Route::post('/post/store', [PostController::class, 'store'])->name('post.store');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.login');
Route::post('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard.login');
Route::get('/dashboard', [AdminController::class, 'show_dashboard'])->name('dashboard');
Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::get('/all-category-product', [CategoryProduct::class, 'all_category_product'])->name('category.index');
Route::get('/create-category-product', [CategoryProduct::class, 'create'])->name('category.create');
Route::post('/save-category-product', [CategoryProduct::class, 'store'])->name('category.store');
Route::get('/edit-category-product/{category_product_id}', [CategoryProduct::class, 'edit'])->name('category.edit');
Route::post('/update-category-product/{category_product_id}', [CategoryProduct::class, 'update'])->name('category.update');
Route::get('/unactive-category-product/{category_product_id}', [CategoryProduct::class, 'unactive_category_product'])->name('category.unactive');
Route::get('/active-category-product/{category_product_id}', [CategoryProduct::class, 'active_category_product'])->name('category.active');
