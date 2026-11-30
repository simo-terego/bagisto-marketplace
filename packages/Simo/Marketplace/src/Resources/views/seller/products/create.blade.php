<x-shop::layouts>
    <x-slot:title>
        Add Product
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Add a product</h1>

        <p class="mt-2 text-sm text-zinc-600">Your product will be reviewed by the administrator before it appears on the storefront.</p>

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.products.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Product name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">SKU *</label>
                <input type="text" name="sku" value="{{ old('sku') }}" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <p class="mt-1 text-xs text-zinc-500">Letters, numbers, dashes and underscores only. It is also used for the product URL.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Price (MAD) *</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Stock quantity *</label>
                    <input type="number" min="0" name="quantity" value="{{ old('quantity', 10) }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Category *</label>
                    <select name="category_id" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                        <option value="">Select a category</option>
                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">Weight (kg)</label>
                    <input type="number" step="0.01" min="0" name="weight" value="{{ old('weight', 1) }}"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Short description</label>
                <textarea name="short_description" rows="2"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('short_description') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Description</label>
                <textarea name="description" rows="4"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">Product images</label>
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <p class="mt-1 text-xs text-zinc-500">Up to 5 images, JPG/PNG/WebP, max 2 MB each. The first image is the main image shown on your shop page.</p>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Create product
                </button>

                <a href="{{ route('shop.marketplace.seller.products.index') }}"
                    class="rounded-md border border-zinc-300 px-6 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-shop::layouts>
