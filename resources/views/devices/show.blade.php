<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Device {{ $device->asset_tag }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded">
                <dl class="grid grid-cols-3 gap-y-3 text-sm">
                    <dt class="font-semibold">Asset tag</dt><dd class="col-span-2">{{ $device->asset_tag }}</dd>
                    <dt class="font-semibold">Serial number</dt><dd class="col-span-2">{{ $device->serial_no }}</dd>
                    <dt class="font-semibold">Brand / model</dt><dd class="col-span-2">{{ $device->brand }} {{ $device->model }}</dd>
                    <dt class="font-semibold">Operating system</dt><dd class="col-span-2">{{ $device->os ?? '-' }}</dd>
                    <dt class="font-semibold">Status</dt><dd class="col-span-2">{{ ucfirst($device->status) }}</dd>
                    <dt class="font-semibold">Warranty ends</dt><dd class="col-span-2">{{ $device->warranty_end ?? '-' }}</dd>
                </dl>
                <div class="mt-6 flex gap-4 text-sm">
                    <a href="{{ route('devices.edit', $device) }}" class="text-indigo-600 hover:underline">Edit</a>
                    <a href="{{ route('devices.index') }}" class="text-gray-600 hover:underline">Back to list</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>