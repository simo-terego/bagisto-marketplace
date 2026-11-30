<x-admin::layouts>
    <x-slot:title>
        Homepage Sections
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">Homepage Sections</p>
            <p class="mt-1 text-sm text-gray-500">Active sections render on the storefront homepage in sort order. Changes apply immediately (render cache is cleared on save).</p>
        </div>

        <a href="{{ route('admin.marketplace.sections.create') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Add section
        </a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Channel</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($sections as $section)
                    <tr>
                        <td class="px-4 py-3">{{ $section->sort_order }}</td>
                        <td class="px-4 py-3 font-medium">{{ $section->name }}</td>
                        <td class="px-4 py-3">{{ \Simo\Marketplace\Models\HomepageSection::TYPES[$section->type] ?? $section->type }}</td>
                        <td class="px-4 py-3">{{ $section->channel }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $section->status ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $section->status ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.marketplace.sections.edit', $section->id) }}" class="text-blue-600 hover:underline">Edit</a>

                                <form method="POST" action="{{ route('admin.marketplace.sections.toggle', $section->id) }}">
                                    @csrf
                                    <button type="submit" class="text-gray-600 hover:underline">{{ $section->status ? 'Hide' : 'Show' }}</button>
                                </form>

                                <form method="POST" action="{{ route('admin.marketplace.sections.destroy', $section->id) }}" onsubmit="return confirm('Delete this section?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No homepage sections yet. Add one to start building the homepage.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $sections->links() }}</div>
</x-admin::layouts>
