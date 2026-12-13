@csrf
<div class="space-y-4">
    @if (! $issue)
        <div>
            <x-input-label for="device_id" value="Which laptop?" />
            <select id="device_id" name="device_id" class="mt-1 block w-full rounded-md border-gray-300">
                @foreach ($devices as $d)
                    <option value="{{ $d->id }}" @selected(old('device_id') == $d->id)>
                        {{ $d->asset_tag }} - {{ $d->brand }} {{ $d->model }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('device_id')" class="mt-2" />
        </div>
    @else
        <p class="text-sm"><span class="font-semibold">Laptop:</span> {{ $issue->device->asset_tag }} - {{ $issue->device->brand }} {{ $issue->device->model }}</p>
    @endif

    <div>
        <x-input-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $issue?->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="priority" value="How urgent is it?" />
        <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($priorities as $p)
                <option value="{{ $p }}" @selected(old('priority', $issue?->priority ?? 'medium') === $p)>{{ ucfirst($p) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('priority')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="title" value="Short summary" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
            :value="old('title', $issue?->title)" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="What is happening?" />
        <textarea id="description" name="description" rows="5"
                  class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $issue?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>Submit</x-primary-button>
        <a href="{{ route('issues.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
    </div>
</div>