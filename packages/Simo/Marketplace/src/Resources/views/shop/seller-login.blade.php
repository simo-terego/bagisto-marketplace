<x-shop::layouts>
    <x-slot:title>
        Seller Login
    </x-slot>

    <div class="mx-auto max-w-md px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Seller login</h1>

        <p class="mt-2 text-sm text-zinc-600">
            Log in to manage your shop, products and orders. New here?
            <a href="{{ route('shop.marketplace.become_seller') }}" class="font-medium text-blue-600 hover:underline">Become a seller</a>
        </p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.login.store') }}" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Password *</label>
                <input type="password" name="password" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <button type="submit"
                class="mt-2 rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Log in
            </button>
        </form>
    </div>
</x-shop::layouts>
