@csrf
<div class="space-y-4">
    @foreach ([
        'asset_tag' => 'Asset tag',
        'serial_no' => 'Serial number',
        'brand' => 'Brand',
        'model' => 'Model',
        'os' => 'Operating system',
    ] as $field => $label)
        <div>
            <x-input-label :for="$field" :value="$label" />
            <x-text-input :id="$field" :name="$field" type="text" class="mt-1 block w-full"
                :value="old($field, $device?->$field)" />
            <x-input-error :messages="$errors->get($field)" class="mt-2" />
        </div>
    @endforeach

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected(old('status', $device?->status ?? 'available') === $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="warranty_end" value="Warranty ends" />
        <x-text-input id="warranty_end" name="warranty_end" type="date" class="mt-1 block w-full"
            :value="old('warranty_end', $device?->warranty_end)" />
        <x-input-error :messages="$errors->get('warranty_end')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>Save</x-primary-button>
        <a href="{{ route('devices.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
    </div>
</div>