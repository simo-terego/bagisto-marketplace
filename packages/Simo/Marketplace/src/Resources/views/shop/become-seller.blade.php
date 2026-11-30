<x-shop::layouts>
    <x-slot:title>
        Become a Seller
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Sell on our marketplace</h1>

        <p class="mt-2 text-sm text-zinc-600">
            Register your shop below. An administrator reviews every application before the shop goes live.
            Cash on delivery is supported for all orders.
        </p>

        @if (! $registrationOpen)
            <div class="mt-6 rounded-md bg-amber-50 p-4 text-sm text-amber-800">
                Seller registration is currently closed. Please contact the store administrator.
            </div>
        @else
            @if ($errors->any())
                <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('shop.marketplace.become_seller.store') }}" class="mt-6 grid gap-4">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Shop name *</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Shop URL (slug) *</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <p class="mt-1 text-xs text-zinc-500">Your shop will be visible at /seller/your-shop-name. Letters, numbers, dashes and underscores only.</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">About your shop</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">Password *</label>
                        <input type="password" name="password" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">Confirm password *</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="mt-2 rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Submit application
                </button>
            </form>
        @endif
    </div>
</x-shop::layouts>
