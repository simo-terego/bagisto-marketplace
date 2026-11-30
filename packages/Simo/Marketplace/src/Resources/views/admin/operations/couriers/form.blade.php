<x-admin::layouts>
    <x-slot:title>
        {{ $courier ? 'Edit Courier' : 'Add Courier' }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $courier ? 'Edit '.$courier->name : 'Add courier / driver' }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $courier ? route('admin.marketplace.operations.couriers.update', $courier->id) : route('admin.marketplace.operations.couriers.store') }}" class="mt-6 max-w-xl space-y-4">
        @csrf
        @if ($courier)
            @method('PUT')
        @endif

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Type</label>
            <select name="type" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                <option value="external" {{ ($courier?->type ?? 'external') === 'external' ? 'selected' : '' }}>External courier</option>
                <option value="driver" {{ ($courier?->type ?? '') === 'driver' ? 'selected' : '' }}>In-house driver</option>
            </select>
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Name</label>
            <input type="text" name="name" value="{{ old('name', $courier?->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Code</label>
            <input type="text" name="code" value="{{ old('code', $courier?->code) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            @if (! $courier)
                <p class="mt-1 text-xs text-gray-500">External codes: {{ implode(', ', $externalCodes) }}. Drivers use any unique code, e.g. driver-youssef.</p>
            @endif
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $courier?->phone) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-gray-500">Zone rates (MAD)</p>
            <div class="mt-1 grid grid-cols-4 gap-2">
                <div>
                    <label class="text-xs text-gray-500">Casablanca</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[casablanca]" value="{{ old('zone_rates.casablanca', $courier?->zone_rates['casablanca'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">Big cities</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[big_cities]" value="{{ old('zone_rates.big_cities', $courier?->zone_rates['big_cities'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">North</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[north]" value="{{ old('zone_rates.north', $courier?->zone_rates['north'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">South</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[south]" value="{{ old('zone_rates.south', $courier?->zone_rates['south'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
            </div>
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Carrier API URL (external couriers only)</label>
            <input type="text" name="api_url" value="{{ old('api_url', $courier?->api_credentials['api_url'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">Carrier API key (leave blank to keep the current one)</label>
            <input type="password" name="api_key" value="" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $courier?->is_active ?? true) ? 'checked' : '' }}>
            <label class="text-sm">Active</label>
        </div>

        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
    </form>
</x-admin::layouts>
