<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ auth()->user()->role === 'admin' ? 'Device handovers' : 'My handovers' }}
            </h2>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('handovers.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700">
                    New handover
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="GET" class="flex flex-wrap gap-2 bg-white p-4 rounded shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search employee name, asset tag or serial"
                       class="rounded-md border-gray-300 grow">
                <select name="state" class="rounded-md border-gray-300">
                    <option value="">All statuses</option>
                    <option value="pending" @selected(request('state') === 'pending')>Pending</option>
                    <option value="active" @selected(request('state') === 'active')>Acknowledged</option>
                    <option value="returned" @selected(request('state') === 'returned')>Returned</option>
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase">Filter</button>
                <a href="{{ route('handovers.index') }}" class="px-2 text-sm text-gray-600 self-center">Reset</a>
            </form>

            <div class="bg-white shadow-sm rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Ref</th>
                            <th class="p-3">Employee</th>
                            <th class="p-3">Device</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($handovers as $h)
                            <tr class="border-t">
                                <td class="p-3">HO-{{ str_pad($h->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-3">{{ $h->employee->name }}</td>
                                <td class="p-3">{{ $h->device->asset_tag }} ({{ $h->device->model }})</td>
                                <td class="p-3">{{ $h->handover_date->format('d M Y') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs
                                        {{ $h->state() === 'Pending' ? 'bg-yellow-100 text-yellow-800' : ($h->state() === 'Returned' ? 'bg-gray-200 text-gray-700' : 'bg-green-100 text-green-800') }}">
                                        {{ $h->state() }}
                                    </span>
                                </td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('handovers.show', $h) }}" class="text-indigo-600 hover:underline">View</a>
                                    <a href="{{ route('handovers.pdf', $h) }}" class="text-indigo-600 hover:underline">PDF</a>
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('handovers.edit', $h) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('handovers.destroy', $h) }}"
                                              onsubmit="return confirm('Delete this handover record? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-gray-500">No handovers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $handovers->links() }}
        </div>
    </div>
</x-app-layout>