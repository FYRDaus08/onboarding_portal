<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Devices</h2>
            <a href="{{ route('devices.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700">
                Add device
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <form method="GET" class="flex flex-wrap gap-2 bg-white p-4 rounded shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search asset tag, serial or model"
                       class="rounded-md border-gray-300 grow">
                <select name="status" class="rounded-md border-gray-300">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase">Filter</button>
                <a href="{{ route('devices.index') }}" class="px-2 text-sm text-gray-600 self-center">Reset</a>
            </form>

            <div class="bg-white shadow-sm rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Asset tag</th>
                            <th class="p-3">Serial no</th>
                            <th class="p-3">Device</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($devices as $device)
                            <tr class="border-t">
                                <td class="p-3">{{ $device->asset_tag }}</td>
                                <td class="p-3">{{ $device->serial_no }}</td>
                                <td class="p-3">{{ $device->brand }} {{ $device->model }}</td>
                                <td class="p-3">{{ ucfirst($device->status) }}</td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('devices.show', $device) }}" class="text-indigo-600 hover:underline">View</a>
                                    <a href="{{ route('devices.edit', $device) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('devices.destroy', $device) }}"
                                          onsubmit="return confirm('Delete this device? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center text-gray-500">No devices found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $devices->links() }}
        </div>
    </div>
</x-app-layout>