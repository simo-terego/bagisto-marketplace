<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Shop\GuestOrderController;
use Simo\Marketplace\Http\Controllers\Shop\ProductViewController;
use Simo\Marketplace\Http\Controllers\Shop\SectionProductController;
use Simo\Marketplace\Http\Controllers\Shop\SellerRegistrationController;
use Simo\Marketplace\Http\Controllers\Shop\SellerSessionController;
use Simo\Marketplace\Http\Controllers\Shop\SellerShopController;

/**
 * Public storefront routes for the marketplace.
 */
Route::get('marketplace/sections/products', [SectionProductController::class, 'index'])
    ->name('shop.marketplace.sections.products');

Route::get('marketplace/pv/{id}', ProductViewController::class)
    ->whereNumber('id')
    ->name('shop.marketplace.product_view');

Route::get('track-order', [GuestOrderController::class, 'show'])
    ->name('shop.marketplace.guest_order.show');

Route::post('track-order', [GuestOrderController::class, 'lookup'])
    ->name('shop.marketplace.guest_order.lookup');
Route::get('become-seller', [SellerRegistrationController::class, 'show'])
    ->name('shop.marketplace.become_seller');

Route::post('become-seller', [SellerRegistrationController::class, 'store'])
    ->name('shop.marketplace.become_seller.store');

Route::get('seller/login', [SellerSessionController::class, 'show'])
    ->name('shop.marketplace.seller.login');

Route::post('seller/login', [SellerSessionController::class, 'login'])
    ->name('shop.marketplace.seller.login.store');

Route::get('seller/{slug}', [SellerShopController::class, 'show'])
    ->name('shop.marketplace.seller.shop');
