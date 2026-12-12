<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Handover HO-{{ str_pad($handover->id, 5, '0', STR_PAD_LEFT) }}
        </h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded">
                <dl class="grid grid-cols-3 gap-y-3 text-sm">
                    <dt class="font-semibold">Employee</dt><dd class="col-span-2">{{ $handover->employee->name }}</dd>
                    <dt class="font-semibold">Issued by</dt><dd class="col-span-2">{{ $handover->issuer->name }}</dd>
                    <dt class="font-semibold">Device</dt><dd class="col-span-2">{{ $handover->device->asset_tag }} - {{ $handover->device->brand }} {{ $handover->device->model }}</dd>
                    <dt class="font-semibold">Serial number</dt><dd class="col-span-2">{{ $handover->device->serial_no }}</dd>
                    <dt class="font-semibold">Handover date</dt><dd class="col-span-2">{{ $handover->handover_date->format('d M Y') }}</dd>
                    <dt class="font-semibold">Condition</dt><dd class="col-span-2">{{ $handover->condition }}</dd>
                    <dt class="font-semibold">Accessories</dt><dd class="col-span-2">{{ $handover->accessories->pluck('name')->join(', ') ?: 'None' }}</dd>
                    <dt class="font-semibold">Notes</dt><dd class="col-span-2">{{ $handover->notes ?? '-' }}</dd>
                    <dt class="font-semibold">Status</dt><dd class="col-span-2">{{ $handover->state() }}</dd>
                    <dt class="font-semibold">Acknowledged</dt><dd class="col-span-2">{{ $handover->acknowledged_at?->format('d M Y, H:i') ?? 'Not yet' }}</dd>
                    <dt class="font-semibold">Returned</dt><dd class="col-span-2">{{ $handover->return_date?->format('d M Y') ?? '-' }}</dd>
                </dl>

                <div class="mt-6 flex flex-wrap items-center gap-4 text-sm">
                    @if (auth()->id() === $handover->employee_id && ! $handover->acknowledged_at)
                        <form method="POST" action="{{ route('handovers.acknowledge', $handover) }}">
                            @csrf
                            <x-primary-button>I confirm I received this laptop</x-primary-button>
                        </form>
                    @endif
                    <a href="{{ route('handovers.pdf', $handover) }}" class="text-indigo-600 hover:underline">Download PDF</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('handovers.edit', $handover) }}" class="text-indigo-600 hover:underline">Edit</a>
                    @endif
                    <a href="{{ route('handovers.index') }}" class="text-gray-600 hover:underline">Back to list</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>