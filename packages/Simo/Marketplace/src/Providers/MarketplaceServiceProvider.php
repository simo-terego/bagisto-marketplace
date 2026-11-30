<?php

namespace Simo\Marketplace\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Simo\Marketplace\Listeners\CodCaseListener;
use Simo\Marketplace\Listeners\LoyaltyCartListener;
use Simo\Marketplace\Listeners\OrderCommissionListener;
use Simo\Marketplace\Listeners\OrderLoyaltyListener;
use Simo\Marketplace\Listeners\OrderPlacedLoyaltyListener;
use Simo\Marketplace\Listeners\ProductViewCounterListener;
use Simo\Marketplace\Listeners\RecentlyViewedListener;
use Simo\Marketplace\Listeners\RefundLoyaltyListener;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Support\HomepageSections;
use Simo\Marketplace\Support\LoyaltyPoints;

class MarketplaceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php', 'core'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/menu.php', 'menu.admin'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php', 'acl'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/carriers.php', 'carriers'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/customer-menu.php', 'menu.customer'
        );

        config([
            'auth.guards.seller' => [
                'driver' => 'session',
                'provider' => 'sellers',
            ],
            'auth.providers.sellers' => [
                'driver' => 'eloquent',
                'model' => Seller::class,
            ],
        ]);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'marketplace');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/seller-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/customer-routes.php');

        Route::middleware(['web', 'shop'])
            ->group(__DIR__.'/../Routes/store-front-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/admin-routes.php');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/operations-admin-routes.php');

        Event::listen('checkout.order.save.after', OrderCommissionListener::class);

        Event::listen('checkout.order.save.after', CodCaseListener::class);

        Event::listen('sales.order.update-status.before', [OrderLoyaltyListener::class, 'handleBefore']);

        Event::listen('sales.order.update-status.after', [OrderLoyaltyListener::class, 'handleAfter']);

        Event::listen('checkout.cart.collect.totals.after', LoyaltyCartListener::class);

        Event::listen('checkout.order.save.after', OrderPlacedLoyaltyListener::class);

        Event::listen('sales.refund.save.after', RefundLoyaltyListener::class);

        Event::listen('bagisto.shop.products.view.before', RecentlyViewedListener::class);

        Event::listen('bagisto.shop.products.view.before', ProductViewCounterListener::class);

        Event::listen('bagisto.shop.layout.content.after', function ($viewRenderEventManager) {
            if (! request()->routeIs('shop.home.index')) {
                return;
            }

            $html = HomepageSections::renderedHtml();

            if (! $html) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::shop.home.sections-cached', [
                'html' => $html,
            ]);
        });

        Event::listen('bagisto.shop.customers.account.orders.view.before', function ($viewRenderEventManager) {
            $order = $viewRenderEventManager->getParam('order');

            if (! $order) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::customer.orders.timeline', [
                'order' => $order,
            ]);
        });

        Event::listen('bagisto.shop.checkout.cart.summary.coupon.after', function ($viewRenderEventManager) {
            $customer = auth('customer')->user();

            if (! $customer || ! LoyaltyPoints::enabled()) {
                return;
            }

            $pendingPoints = LoyaltyPoints::pendingRedemption();

            $viewRenderEventManager->addTemplate('marketplace::customer.loyalty.redeem-form', [
                'balance' => LoyaltyPoints::balance($customer->id),
                'pendingPoints' => $pendingPoints,
                'pendingDiscount' => LoyaltyPoints::discountForPoints($pendingPoints),
                'redeemPoints' => LoyaltyPoints::redeemPoints(),
                'redeemValue' => LoyaltyPoints::redeemValue(),
                'earnMadPerPoint' => LoyaltyPoints::earnMadPerPoint(),
            ]);
        });

        Event::listen('bagisto.admin.sales.order.list.after', function ($viewRenderEventManager) {
            $order = $viewRenderEventManager->getParam('order');

            if (! $order) {
                return;
            }

            $viewRenderEventManager->addTemplate('marketplace::admin.orders.seller-split', [
                'order' => $order,
            ]);
        });
    }
}
