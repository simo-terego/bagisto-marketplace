<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Admin\CouponController;
use Simo\Marketplace\Http\Controllers\Admin\HomepageSectionController;
use Simo\Marketplace\Http\Controllers\Admin\PayoutController;
use Simo\Marketplace\Http\Controllers\Admin\ReturnRequestController;
use Simo\Marketplace\Http\Controllers\Admin\SellerController;

/**
 * Admin routes for the marketplace.
 */
Route::prefix('marketplace/payouts')->group(function () {
    Route::get('', [PayoutController::class, 'index'])
        ->name('admin.marketplace.payouts.index');

    Route::post('{id}/approve', [PayoutController::class, 'approve'])
        ->name('admin.marketplace.payouts.approve');

    Route::post('{id}/pay', [PayoutController::class, 'pay'])
        ->name('admin.marketplace.payouts.pay');

    Route::post('{id}/reject', [PayoutController::class, 'reject'])
        ->name('admin.marketplace.payouts.reject');
});

Route::prefix('marketplace/sellers')->group(function () {
    Route::get('', [SellerController::class, 'index'])
        ->name('admin.marketplace.sellers.index');

    Route::get('create', [SellerController::class, 'create'])
        ->name('admin.marketplace.sellers.create');

    Route::post('', [SellerController::class, 'store'])
        ->name('admin.marketplace.sellers.store');

    Route::get('{id}/edit', [SellerController::class, 'edit'])
        ->name('admin.marketplace.sellers.edit');

    Route::put('{id}', [SellerController::class, 'update'])
        ->name('admin.marketplace.sellers.update');

    Route::post('{id}/approve', [SellerController::class, 'approve'])
        ->name('admin.marketplace.sellers.approve');

    Route::post('{id}/reject', [SellerController::class, 'reject'])
        ->name('admin.marketplace.sellers.reject');

    Route::post('{id}/suspend', [SellerController::class, 'suspend'])
        ->name('admin.marketplace.sellers.suspend');

    Route::post('{sellerId}/products/{productId}/approve', [SellerController::class, 'approveProduct'])
        ->name('admin.marketplace.sellers.products.approve');

    Route::post('{sellerId}/products/{productId}/unapprove', [SellerController::class, 'unapproveProduct'])
        ->name('admin.marketplace.sellers.products.unapprove');
});

Route::prefix('marketplace/returns')->group(function () {
    Route::get('', [ReturnRequestController::class, 'index'])
        ->name('admin.marketplace.returns.index');

    Route::post('{id}/approve', [ReturnRequestController::class, 'approve'])
        ->name('admin.marketplace.returns.approve');

    Route::post('{id}/reject', [ReturnRequestController::class, 'reject'])
        ->name('admin.marketplace.returns.reject');
});

Route::prefix('marketplace/coupons')->group(function () {
    Route::get('', [CouponController::class, 'index'])
        ->name('admin.marketplace.coupons.index');
});

Route::prefix('marketplace/sections')->group(function () {
    Route::get('', [HomepageSectionController::class, 'index'])
        ->name('admin.marketplace.sections.index');

    Route::get('create', [HomepageSectionController::class, 'create'])
        ->name('admin.marketplace.sections.create');

    Route::post('', [HomepageSectionController::class, 'store'])
        ->name('admin.marketplace.sections.store');

    Route::get('{id}/edit', [HomepageSectionController::class, 'edit'])
        ->name('admin.marketplace.sections.edit');

    Route::put('{id}', [HomepageSectionController::class, 'update'])
        ->name('admin.marketplace.sections.update');

    Route::delete('{id}', [HomepageSectionController::class, 'destroy'])
        ->name('admin.marketplace.sections.destroy');

    Route::post('{id}/toggle', [HomepageSectionController::class, 'toggle'])
        ->name('admin.marketplace.sections.toggle');
});
