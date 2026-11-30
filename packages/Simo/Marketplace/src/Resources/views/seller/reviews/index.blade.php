<x-shop::layouts>
    <x-slot:title>
        Product Reviews
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Reviews on your products</h1>

        <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">&larr; Back to dashboard</a>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if ($reviews->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">No reviews yet.</p>
        @else
            <div class="mt-6 space-y-4">
                @foreach ($reviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-5">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        @if ($review->title)
                            <p class="mt-1 text-sm font-medium text-zinc-800">{{ $review->title }}</p>
                        @endif
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->customer->first_name ?? $review->name }} · {{ $review->created_at->format('Y-m-d') }} · {{ $review->status }}</p>

                        @if ($replies->has($review->id))
                            <p class="mt-3 rounded-md bg-blue-50 p-3 text-sm text-blue-800"><span class="font-semibold">Your reply:</span> {{ $replies->get($review->id)->reply }}</p>
                        @endif

                        <form method="POST" action="{{ route('shop.marketplace.seller.reviews.reply', $review->id) }}" class="mt-3">
                            @csrf
                            <label class="block text-xs font-medium text-zinc-600">{{ $replies->has($review->id) ? 'Update your reply' : 'Reply to this review' }}</label>
                            <textarea name="reply" rows="2" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('reply', $replies->has($review->id) ? $replies->get($review->id)->reply : '') }}</textarea>
                            <button type="submit" class="mt-2 rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save reply</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $reviews->links() }}</div>
        @endif
    </div>
</x-shop::layouts>
