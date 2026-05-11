<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $warung = \App\Models\User::first();
    $categories = \App\Models\Category::all();
    $menus = \App\Models\Menu::where('is_active', true)
        ->where('is_daily', true)
        ->with('category')
        ->get();
    return view('landing', compact('warung', 'categories', 'menus'));
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/kasir', [\App\Http\Controllers\TransactionController::class, 'index'])->middleware(['auth', 'verified'])->name('kasir');
Route::post('/kasir', [\App\Http\Controllers\TransactionController::class, 'store'])->middleware(['auth', 'verified'])->name('kasir.store');
Route::post('/kasir/menu', [\App\Http\Controllers\TransactionController::class, 'storeMenu'])->middleware(['auth', 'verified'])->name('kasir.menu.store');
Route::post('/kasir/category', [\App\Http\Controllers\TransactionController::class, 'storeCategory'])->middleware(['auth', 'verified'])->name('kasir.category.store');
Route::put('/kasir/menu/{id}', [\App\Http\Controllers\TransactionController::class, 'updateMenu'])->middleware(['auth', 'verified'])->name('kasir.menu.update');
Route::delete('/kasir/menu/{id}', [\App\Http\Controllers\TransactionController::class, 'destroyMenu'])->middleware(['auth', 'verified'])->name('kasir.menu.destroy');

Route::get('/dapur', [\App\Http\Controllers\DishController::class, 'dapur'])->middleware(['auth', 'verified'])->name('dapur');
Route::get('/stok', [\App\Http\Controllers\DishController::class, 'stok'])->middleware(['auth', 'verified'])->name('stok');
Route::get('/belanja', [\App\Http\Controllers\DishController::class, 'belanja'])->middleware(['auth', 'verified'])->name('belanja');
Route::get('/keuangan', function() { return view('keuangan'); })->middleware(['auth', 'verified'])->name('keuangan');
Route::get('/analytics', function() { return view('analytics'); })->middleware(['auth', 'verified'])->name('analytics');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/auth/google', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';
