<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\CategoryController;

Route::resource('warga', WargaController::class);
Route::middleware(['auth', 'warga'])->group(function () {
    Route::get('/warga/payment', [App\Http\Controllers\WargaPaymentController::class, 'index'])->name('warga.payment');
});

Route::resource('/admin/category', CategoryController::class)->middleware(['auth','admin']);
Route::get('/', function () {
    return view('welcome');
});

Route::get('admin', [AdminController::class, 'index']);
Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);

Route::middleware(['auth'])->group(function() {
    Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->middleware('checkAdmin');
    Route::resource('/admin/warga',AdminController::class)->middleware('checkAdmin');
    Route::resource('/admin/payment',PaymentController::class)->middleware('checkAdmin');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth', 'warga'])->prefix('warga')->group(function () {
    Route::get('/dashboard', [WargaPaymentController::class, 'index'])->name('warga.dashboard');
});

Route::get('/admin/warga/{user}/history', [App\Http\Controllers\WargaPaymentController::class, 'history'])
    ->name('warga.payment.history')
    ->middleware(['auth','admin']); 
Route::get('/warga/payment/history', [App\Http\Controllers\WargaPaymentController::class, 'myHistory'])
    ->name('warga.my.history')
    ->middleware(['auth','warga']);

Route::resource('/admin/category', CategoryController::class)->middleware('auth','admin');
Route::resource('/admin/payment', PaymentController::class)->middleware('auth','admin');

Route::resource('category', CategoryController::class);
Route::middleware('auth')->group(function(){
    Route::get('/warga/payments', [WargaPaymentController::class,'index'])->name('warga.payments.index');
});
