<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ auth()->user()->role === 'admin' ? 'Issue reports' : 'My issue reports' }}
            </h2>
            @if (auth()->user()->role === 'employee')
                <a href="{{ route('issues.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700">
                    Report a problem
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
                       placeholder="Search title, details or asset tag"
                       class="rounded-md border-gray-300 grow">
                <select name="status" class="rounded-md border-gray-300">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="priority" class="rounded-md border-gray-300">
                    <option value="">All priorities</option>
                    @foreach ($priorities as $p)
                        <option value="{{ $p }}" @selected(request('priority') === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
                <select name="category" class="rounded-md border-gray-300">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase">Filter</button>
                <a href="{{ route('issues.index') }}" class="px-2 text-sm text-gray-600 self-center">Reset</a>
            </form>

            <div class="bg-white shadow-sm rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Title</th>
                            @if (auth()->user()->role === 'admin') <th class="p-3">Reported by</th> @endif
                            <th class="p-3">Laptop</th>
                            <th class="p-3">Category</th>
                            <th class="p-3">Priority</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($issues as $i)
                            <tr class="border-t">
                                <td class="p-3">{{ $i->id }}</td>
                                <td class="p-3">{{ $i->title }}</td>
                                @if (auth()->user()->role === 'admin') <td class="p-3">{{ $i->user->name }}</td> @endif
                                <td class="p-3">{{ $i->device->asset_tag }}</td>
                                <td class="p-3">{{ $i->category->name }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs
                                        {{ $i->priority === 'high' ? 'bg-red-100 text-red-800' : ($i->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-700') }}">
                                        {{ ucfirst($i->priority) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs
                                        {{ $i->status === 'resolved' ? 'bg-green-100 text-green-800' : ($i->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $i->statusLabel() }}
                                    </span>
                                </td>
                                <td class="p-3">{{ $i->created_at->format('d M Y') }}</td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('issues.show', $i) }}" class="text-indigo-600 hover:underline">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="p-6 text-center text-gray-500">No reports found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $issues->links() }}
        </div>
    </div>
</x-app-layout>