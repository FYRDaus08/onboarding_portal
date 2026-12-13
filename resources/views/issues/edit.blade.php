<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->role === 'admin' ? 'Handle report' : 'Edit report' }}
        </h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('issues.update', $issue) }}" class="bg-white p-6 shadow-sm rounded">
                @method('PUT')
                @if (auth()->user()->role === 'admin')
                    @csrf
                    <div class="space-y-4">
                        <div class="text-sm space-y-1">
                            <p><span class="font-semibold">From:</span> {{ $issue->user->name }}</p>
                            <p><span class="font-semibold">Laptop:</span> {{ $issue->device->asset_tag }} ({{ $issue->device->model }})</p>
                            <p><span class="font-semibold">Category:</span> {{ $issue->category->name }}</p>
                            <p><span class="font-semibold">Title:</span> {{ $issue->title }}</p>
                            <p class="whitespace-pre-line"><span class="font-semibold">Details:</span> {{ $issue->description }}</p>
                        </div>

                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300">
                                @foreach ($statuses as $s)
                                    <option value="{{ $s }}" @selected(old('status', $issue->status) === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="priority" value="Priority" />
                            <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-gray-300">
                                @foreach ($priorities as $p)
                                    <option value="{{ $p }}" @selected(old('priority', $issue->priority) === $p)>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="resolution" value="Resolution (required when resolved)" />
                            <textarea id="resolution" name="resolution" rows="4"
                                      class="mt-1 block w-full rounded-md border-gray-300">{{ old('resolution', $issue->resolution) }}</textarea>
                            <x-input-error :messages="$errors->get('resolution')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Save</x-primary-button>
                            <a href="{{ route('issues.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                        </div>
                    </div>
                @else
                    @include('issues._form')
                @endif
            </form>
        </div>
    </div>
</x-app-layout>