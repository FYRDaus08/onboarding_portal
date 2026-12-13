<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Knowledge Base</h2>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('kb.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700">
                    New article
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
                       placeholder="Search guides, e.g. battery, wifi, lost laptop"
                       class="rounded-md border-gray-300 grow">
                <select name="category" class="rounded-md border-gray-300">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase">Search</button>
                <a href="{{ route('kb.index') }}" class="px-2 text-sm text-gray-600 self-center">Reset</a>
            </form>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $a)
                    <div class="bg-white p-5 shadow-sm rounded flex flex-col">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="px-2 py-1 rounded bg-indigo-100 text-indigo-800">{{ $a->category->name }}</span>
                            @if ($a->status === 'draft')
                                <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800">Draft</span>
                            @endif
                        </div>
                        <a href="{{ route('kb.show', $a) }}" class="mt-3 font-semibold text-gray-900 hover:underline">{{ $a->title }}</a>
                        <p class="mt-2 text-sm text-gray-600 grow">
                            {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($a->body)), 120) }}
                        </p>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('kb.edit', $a) }}" class="mt-3 text-sm text-indigo-600 hover:underline">Edit</a>
                        @endif
                    </div>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 bg-white p-6 shadow-sm rounded text-center text-gray-500">
                        No articles found.
                    </div>
                @endforelse
            </div>

            {{ $articles->links() }}
        </div>
    </div>
</x-app-layout>