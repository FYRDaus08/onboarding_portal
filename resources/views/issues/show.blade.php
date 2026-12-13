<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Issue #{{ $issue->id }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded">
                <dl class="grid grid-cols-3 gap-y-3 text-sm">
                    <dt class="font-semibold">Title</dt><dd class="col-span-2">{{ $issue->title }}</dd>
                    <dt class="font-semibold">Reported by</dt><dd class="col-span-2">{{ $issue->user->name }}</dd>
                    <dt class="font-semibold">Laptop</dt><dd class="col-span-2">{{ $issue->device->asset_tag }} ({{ $issue->device->model }})</dd>
                    <dt class="font-semibold">Category</dt><dd class="col-span-2">{{ $issue->category->name }}</dd>
                    <dt class="font-semibold">Priority</dt><dd class="col-span-2">{{ ucfirst($issue->priority) }}</dd>
                    <dt class="font-semibold">Status</dt><dd class="col-span-2">{{ $issue->statusLabel() }}</dd>
                    <dt class="font-semibold">Reported on</dt><dd class="col-span-2">{{ $issue->created_at->format('d M Y, H:i') }}</dd>
                    <dt class="font-semibold">Details</dt><dd class="col-span-2 whitespace-pre-line">{{ $issue->description }}</dd>
                    <dt class="font-semibold">Resolution</dt><dd class="col-span-2 whitespace-pre-line">{{ $issue->resolution ?? 'Not resolved yet' }}</dd>
                </dl>

                <div class="mt-6 flex flex-wrap items-center gap-4 text-sm">
                    @if (auth()->user()->role === 'admin' || (auth()->id() === $issue->user_id && $issue->status === 'open'))
                        <a href="{{ route('issues.edit', $issue) }}" class="text-indigo-600 hover:underline">
                            {{ auth()->user()->role === 'admin' ? 'Handle' : 'Edit' }}
                        </a>
                        <form method="POST" action="{{ route('issues.destroy', $issue) }}"
                              onsubmit="return confirm('Delete this report? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    @endif
                    <a href="{{ route('issues.index') }}" class="text-gray-600 hover:underline">Back to list</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>