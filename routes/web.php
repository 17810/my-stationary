<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\StationaryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
route::middleware(['user.role'])->group(function () {
    route::resource('customers', Usercontroller::class);
route::resource('Stationary', StationaryController::class);
route::resource('categories', CategoriesController::class);
});


route::get('landing', [LandingController::class, 'index'])->name('landing.index');
route::post('/order/make', [OrderController::class, 'store'])->name('order.make')->middleware('auth');
Route::get('/orders', [OrderController::class,'index'])->name('orders.index')->middleware('auth');


