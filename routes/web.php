<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Market\ProductIndex;
use App\Livewire\Vendor\ProductIndex as VendorProductIndex;
use App\Livewire\Vendor\ProductCreate;
use App\Livewire\Vendor\ProductEdit;
use App\Livewire\Vendor\OrderIndex as VendorOrderIndex;
use App\Livewire\Cart\CartIndex;
use App\Livewire\Checkout\CheckoutIndex;
use App\Livewire\Buyer\OrderIndex as BuyerOrderIndex;
use App\Livewire\Buyer\OrderShow;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/marketplace', ProductIndex::class)->name('marketplace');

//Route::view('dashboard', 'dashboard')
//    ->middleware(['auth', 'verified'])
//    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Cart
    Route::get('/cart', CartIndex::class)->name('cart');

    // Checkout
    Route::get('/checkout', CheckoutIndex::class)->name('checkout');

    // Buyer
    Route::get('/orders', BuyerOrderIndex::class)->name('buyer.orders');
    Route::get('/orders/{order}', OrderShow::class)->name('buyer.orders.show');

    // Vendor
    Route::get('/vendor/products', VendorProductIndex::class)->name('vendor.products');
    Route::get('/vendor/products/create', ProductCreate::class)->name('vendor.products.create');
    Route::get('/vendor/products/{product}/edit', ProductEdit::class)->name('vendor.products.edit');
    Route::get('/vendor/orders', VendorOrderIndex::class)->name('vendor.orders');
});

require __DIR__.'/auth.php';
