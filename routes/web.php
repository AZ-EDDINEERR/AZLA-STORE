<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    $settings = StoreSetting::first();
    $featured = Product::where('is_featured', true)->latest()->take(8)->get();
    $newProducts = Product::where('is_new', true)->latest()->take(8)->get();
    $products = Product::latest()->take(12)->get();
    return view('pages.accueil', compact('settings', 'featured', 'newProducts', 'products'));
});

Route::get('/nouveautes', function () {
    $settings = StoreSetting::first();
    $products = Product::where('is_new', true)->latest()->paginate(12);
    return view('pages.nouveautes', compact('settings', 'products'));
})->name('nouveautes');

Route::get('/vetements', function () {
    $settings = StoreSetting::first();
    $categories = ['T-shirts', 'Chemises', 'Pantalons', 'Jeans', 'Vestes'];
    $products = Product::whereIn('category', $categories)->latest()->paginate(12);
    return view('pages.vetements', compact('settings', 'categories', 'products'));
})->name('vetements');

Route::get('/accessoires', function () {
    $settings = StoreSetting::first();
    $products = Product::where('category', 'Accessoires')->latest()->paginate(12);
    return view('pages.accessoires', compact('settings', 'products'));
})->name('accessoires');

Route::get('/promotions', function () {
    $settings = StoreSetting::first();
    $products = Product::whereNotNull('old_price')->latest()->paginate(12);
    return view('pages.promotions', compact('settings', 'products'));
})->name('promotions');

Route::get('/contact', function () {
    $settings = StoreSetting::first();
    return view('pages.contact', compact('settings'));
})->name('contact');

Route::post('/contact', [AdminController::class, 'contact'])->name('contact.submit');

Route::get('/azla-admin-store/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/azla-admin-store/login', [AdminController::class, 'login'])->name('login.submit');
Route::redirect('/login', '/azla-admin-store/login');
Route::redirect('/admin', '/azla-admin-store');

Route::middleware('auth')->prefix('azla-admin-store')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::resource('products', ProductController::class)->except(['show']);
});
