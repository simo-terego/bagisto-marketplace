<x-admin::layouts>
    <x-slot:title>
        {{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $section->exists ? route('admin.marketplace.sections.update', $section->id) : route('admin.marketplace.sections.store') }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if ($section->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name *</label>
                <input type="text" name="name" value="{{ old('name', $section->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Type *</label>
                <select name="type" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (\Simo\Marketplace\Models\HomepageSection::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $section->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Channel *</label>
                <input type="text" name="channel" value="{{ old('channel', $section->channel) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Sort order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <p class="mt-1 text-xs text-gray-500">Lower numbers show first on the homepage.</p>
            </div>
        </div>

        <div>
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                <input type="checkbox" name="status" value="1" @checked(old('status', $section->status))>
                Active (show on homepage)
            </label>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">Section settings</p>
        <p class="text-xs text-gray-500">Fill only the fields your section type uses; the rest are ignored.</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Title</label>
                <input type="text" name="title" value="{{ old('title', $section->setting('title')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $section->setting('subtitle')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Limit (products / reviews)</label>
                <input type="number" name="limit" value="{{ old('limit', $section->setting('limit')) }}" min="1" max="24" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Deal product ID (countdown deal)</label>
                <input type="number" name="product_id" value="{{ old('product_id', $section->setting('product_id')) }}" min="1" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Deal ends at (countdown deal)</label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $section->setting('ends_at') ? date('Y-m-d\TH:i', strtotime($section->setting('ends_at'))) : '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category IDs, comma separated</label>
                <input type="text" name="category_ids" value="{{ old('category_ids', $section->setting('category_ids')) }}" placeholder="e.g. 2,5,9" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image URL (banner / slider)</label>
                <input type="text" name="image_url" value="{{ old('image_url', $section->setting('image_url')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Link URL (banner / slider)</label>
                <input type="text" name="link_url" value="{{ old('link_url', $section->setting('link_url')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">Notification bar</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Bar text</label>
                <input type="text" name="text" value="{{ old('text', $section->setting('text')) }}" placeholder="e.g. Free delivery on orders over 200 MAD" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Show from (optional)</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $section->setting('starts_at') ? date('Y-m-d\TH:i', strtotime($section->setting('starts_at'))) : '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>
        <p class="text-xs text-gray-500">The bar uses the Link URL above and hides after the "Deal ends at" date when set.</p>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">Product grid</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Source</label>
                <select name="source" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (['newest' => 'Newest', 'best_sellers' => 'Best sellers', 'discounted' => 'Discounted (on sale)', 'top_rated' => 'Top rated'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('source', $section->setting('source', 'newest')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-6 pb-2">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                    <input type="checkbox" name="in_stock_only" value="1" @checked(old('in_stock_only', $section->setting('in_stock_only')))>
                    In-stock only
                </label>
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                    <input type="checkbox" name="show_more" value="1" @checked(old('show_more', $section->setting('show_more', '1')))>
                    Show-more button
                </label>
            </div>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">Top Stores</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Seller IDs, comma separated (leave empty for top sellers by product count)</label>
            <input type="text" name="seller_ids" value="{{ old('seller_ids', $section->setting('seller_ids')) }}" placeholder="e.g. 2,1" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">HTML content (static / services content)</label>
            <textarea name="html" rows="4" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old('html', $section->setting('html')) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Links, one per line as Label|/url (footer links)</label>
            <textarea name="links" rows="4" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old('links', $section->setting('links')) }}</textarea>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">Slider / banners (up to 3 slides)</p>

        @foreach ([1, 2, 3] as $n)
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slide {{ $n }} image URL</label>
                    <input type="text" name="slide{{ $n }}_image" value="{{ old('slide'.$n.'_image', $section->setting('slide'.$n.'_image')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slide {{ $n }} title</label>
                    <input type="text" name="slide{{ $n }}_title" value="{{ old('slide'.$n.'_title', $section->setting('slide'.$n.'_title')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slide {{ $n }} link</label>
                    <input type="text" name="slide{{ $n }}_link" value="{{ old('slide'.$n.'_link', $section->setting('slide'.$n.'_link')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
            </div>
        @endforeach

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save section</button>
            <a href="{{ route('admin.marketplace.sections.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
        </div>
    </form>
</x-admin::layouts>
