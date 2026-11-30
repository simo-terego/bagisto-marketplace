<x-admin::layouts>
    <x-slot:title>
        Couriers & Drivers
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Couriers & drivers</p>
        <a href="{{ route('admin.marketplace.operations.couriers.create') }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Add courier / driver</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($couriers->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">No couriers yet. Run the operations seeder to load Sendit, Ozone, Cathedis, Speedaf, Amana and the demo drivers.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Zone rates (MAD)</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($couriers as $courier)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $courier->name }}</td>
                            <td class="px-4 py-3">{{ $courier->type }}</td>
                            <td class="px-4 py-3">{{ $courier->code }}</td>
                            <td class="px-4 py-3">{{ $courier->phone ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($courier->zone_rates)
                                    Casa {{ $courier->zone_rates['casablanca'] ?? '—' }} · Big {{ $courier->zone_rates['big_cities'] ?? '—' }} · North {{ $courier->zone_rates['north'] ?? '—' }} · South {{ $courier->zone_rates['south'] ?? '—' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $courier->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.marketplace.operations.couriers.edit', $courier->id) }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Edit</a>
                                    <form method="POST" action="{{ route('admin.marketplace.operations.couriers.toggle', $courier->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-yellow-500 px-3 py-1.5 text-xs font-semibold text-white">{{ $courier->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
