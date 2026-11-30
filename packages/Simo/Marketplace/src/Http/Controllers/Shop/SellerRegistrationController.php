<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerRepository;
use Simo\Marketplace\Support\Marketplace;
use Webkul\Shop\Http\Controllers\Controller;

class SellerRegistrationController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository
    ) {}

    /**
     * Show the seller registration form.
     */
    public function show()
    {
        return view('marketplace::shop.become-seller', [
            'registrationOpen' => Marketplace::registrationOpen(),
        ]);
    }

    /**
     * Register a new seller as pending approval.
     */
    public function store(Request $request)
    {
        if (! Marketplace::registrationOpen()) {
            return redirect()->back()->with('error', 'Seller registration is currently closed. Please contact the store administrator.');
        }

        $request->validate([
            'shop_name' => 'required|string|max:255',
            'slug' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::notIn(Seller::RESERVED_SLUGS),
                Rule::unique('sellers', 'slug'),
            ],
            'email' => 'required|email|unique:sellers,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
            'description' => 'nullable|string|max:1000',
        ]);

        $this->sellerRepository->create([
            'shop_name' => $request->input('shop_name'),
            'slug' => $request->input('slug'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'description' => $request->input('description'),
            'status' => Seller::STATUS_PENDING,
        ]);

        return redirect()->route('shop.marketplace.seller.login')
            ->with('success', 'Your seller application has been received. You can log in once the administrator approves your shop.');
    }
}
