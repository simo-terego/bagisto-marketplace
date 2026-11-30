<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Illuminate\Http\Request;
use Simo\Marketplace\Support\LoyaltyPoints;
use Webkul\Checkout\Facades\Cart;
use Webkul\Shop\Http\Controllers\Controller;

class LoyaltyRedeemController extends Controller
{
    /**
     * Apply loyalty points as a discount on the current cart.
     */
    public function apply(Request $request)
    {
        $customer = auth('customer')->user();

        if (! $customer) {
            return redirect()->route('shop.customer.session.index');
        }

        if (! LoyaltyPoints::enabled()) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', 'Loyalty points are disabled.');
        }

        $balance = LoyaltyPoints::balance($customer->id);

        $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:'.$balance],
        ], [
            'points.max' => 'You only have '.$balance.' points.',
        ]);

        LoyaltyPoints::setPendingRedemption((int) $request->input('points'));

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', 'Applied '.$request->input('points').' loyalty points as a discount.');
    }

    /**
     * Remove the loyalty points discount from the current cart.
     */
    public function remove()
    {
        LoyaltyPoints::clearPendingRedemption();

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', 'Loyalty points discount removed.');
    }
}
