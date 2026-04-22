<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Market\ProductIndex;
use App\Livewire\Vendor\ProductIndex as VendorProductIndex;
use App\Livewire\Vendor\ProductCreate;
use App\Livewire\Vendor\ProductEdit;
use App\Livewire\Cart\CartIndex;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public marketplace (but Add to Cart requires auth)
Route::get('/marketplace', ProductIndex::class)->name('marketplace');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::get('/cart', CartIndex::class)->name('cart');

    Route::get('/vendor/products', VendorProductIndex::class)->name('vendor.products');
    Route::get('/vendor/products/create', ProductCreate::class)->name('vendor.products.create');
    Route::get('/vendor/products/{product}/edit', ProductEdit::class)->name('vendor.products.edit');
});

require __DIR__.'/auth.php';
