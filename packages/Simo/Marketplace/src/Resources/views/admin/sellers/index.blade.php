<x-admin::layouts>
    <x-slot:title>
        Sellers
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Sellers</p>

        <a href="{{ route('admin.marketplace.sellers.create') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Add seller
        </a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <x-admin::datagrid :src="route('admin.marketplace.sellers.index')" />
</x-admin::layouts>
