@csrf
@php
    $selected = old('accessories', $handover?->accessories->pluck('id')->all() ?? []);
@endphp
<div class="space-y-4">
    @if (! $handover)
        <div>
            <x-input-label for="employee_id" value="Employee" />
            <select id="employee_id" name="employee_id" class="mt-1 block w-full rounded-md border-gray-300">
                <option value="">Select employee</option>
                @foreach ($employees as $e)
                    <option value="{{ $e->id }}" @selected(old('employee_id') == $e->id)>{{ $e->name }} ({{ $e->email }})</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="device_id" value="Device (available only)" />
            <select id="device_id" name="device_id" class="mt-1 block w-full rounded-md border-gray-300">
                <option value="">Select device</option>
                @foreach ($devices as $d)
                    <option value="{{ $d->id }}" @selected(old('device_id') == $d->id)>{{ $d->asset_tag }} - {{ $d->brand }} {{ $d->model }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('device_id')" class="mt-2" />
        </div>
    @else
        <p class="text-sm"><span class="font-semibold">Employee:</span> {{ $handover->employee->name }}</p>
        <p class="text-sm"><span class="font-semibold">Device:</span> {{ $handover->device->asset_tag }} - {{ $handover->device->brand }} {{ $handover->device->model }}</p>
    @endif

    <div>
        <x-input-label for="handover_date" value="Handover date" />
        <x-text-input id="handover_date" name="handover_date" type="date" class="mt-1 block w-full"
            :value="old('handover_date', $handover?->handover_date?->format('Y-m-d') ?? now()->format('Y-m-d'))" />
        <x-input-error :messages="$errors->get('handover_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="condition" value="Condition on handover" />
        <select id="condition" name="condition" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($conditions as $c)
                <option value="{{ $c }}" @selected(old('condition', $handover?->condition ?? 'New') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('condition')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Accessories included" />
        <div class="mt-1 flex flex-wrap gap-4">
            @foreach ($accessories as $a)
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="accessories[]" value="{{ $a->id }}"
                           class="rounded border-gray-300"
                           @checked(in_array($a->id, $selected))>
                    {{ $a->name }}
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('accessories')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="notes" value="Notes" />
        <textarea id="notes" name="notes" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300">{{ old('notes', $handover?->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    @if ($handover)
        <div>
            <x-input-label for="return_date" value="Return date (fill in when the laptop is returned)" />
            <x-text-input id="return_date" name="return_date" type="date" class="mt-1 block w-full"
                :value="old('return_date', $handover->return_date?->format('Y-m-d'))" />
            <x-input-error :messages="$errors->get('return_date')" class="mt-2" />
        </div>
    @endif

    <div class="flex items-center gap-4">
        <x-primary-button>Save</x-primary-button>
        <a href="{{ route('handovers.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
    </div>
</div>