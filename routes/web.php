<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

// Public Routes
Route::get('/', function () {
    $categories = \App\Models\Category::all();
    $featuredProducts = \App\Models\Product::with('category')->where('featured', true)->get();
    return view('welcome', compact('categories', 'featuredProducts'));
})->name('home');

Route::get('/shop', function (Illuminate\Http\Request $request) {
    $query = \App\Models\Product::with('category');

    if ($request->category) {
        $query->whereHas('category', function($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $products = $query->paginate(12);
    $categories = \App\Models\Category::all();

    return view('shop', compact('products', 'categories'));
})->name('shop');

// Cart (Session-based)
use App\Http\Controllers\CartController;

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Admin Routes (Grouped)
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('products', ProductController::class);

    // Extra admin menus (clickable)
    Route::resource('categories', CategoryController::class);
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
});


