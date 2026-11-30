<x-shop::layouts>
    <x-slot:title>
        Store Settings
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Store settings — {{ $seller->shop_name }}</h1>
        <p class="mt-1 text-sm text-zinc-500">Banner, logo and social links shown on your public shop page.</p>

        <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">&larr; Back to dashboard</a>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.settings.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-lg border border-zinc-200 bg-white p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-zinc-700">Shop description</label>
                <textarea name="description" rows="3" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('description', $seller->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700">Banner image (JPG/PNG, max 2 MB)</label>
                    @if ($seller->banner_path)
                        <img src="{{ Storage::url($seller->banner_path) }}" alt="Current banner" loading="lazy" class="mt-2 h-24 w-full rounded-md object-cover">
                    @endif
                    <input type="file" name="banner" accept="image/*" class="mt-2 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-700">Logo (JPG/PNG, max 1 MB)</label>
                    @if ($seller->logo_path)
                        <img src="{{ Storage::url($seller->logo_path) }}" alt="Current logo" loading="lazy" class="mt-2 h-24 w-24 rounded-md object-cover">
                    @endif
                    <input type="file" name="logo" accept="image/*" class="mt-2 w-full text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $seller->facebook_url) }}" placeholder="https://facebook.com/..." class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-700">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $seller->instagram_url) }}" placeholder="https://instagram.com/..." class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-700">WhatsApp number</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $seller->whatsapp) }}" placeholder="06xxxxxxxx" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>
            </div>

            <button type="submit" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save settings</button>
        </form>
    </div>
</x-shop::layouts>
