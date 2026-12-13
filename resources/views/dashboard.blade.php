<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (auth()->user()->role === 'admin')
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($cards as [$label, $value, $url])
                        <a href="{{ $url }}" class="bg-white p-5 shadow-sm rounded hover:shadow">
                            <div class="text-3xl font-semibold text-gray-900">{{ $value }}</div>
                            <div class="mt-1 text-sm text-gray-600">{{ $label }}</div>
                        </a>
                    @endforeach
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="bg-white shadow-sm rounded p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">Latest issue reports</h3>
                            <a href="{{ route('issues.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                        </div>
                        <ul class="divide-y text-sm">
                            @forelse ($recentIssues as $i)
                                <li class="py-2">
                                    <a href="{{ route('issues.show', $i) }}" class="font-medium hover:underline">{{ $i->title }}</a>
                                    <div class="text-gray-500">{{ $i->user->name }} - {{ $i->device->asset_tag }} - {{ $i->statusLabel() }}</div>
                                </li>
                            @empty
                                <li class="py-2 text-gray-500">No reports yet.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-white shadow-sm rounded p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">Latest handovers</h3>
                            <a href="{{ route('handovers.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                        </div>
                        <ul class="divide-y text-sm">
                            @forelse ($recentHandovers as $h)
                                <li class="py-2">
                                    <a href="{{ route('handovers.show', $h) }}" class="font-medium hover:underline">{{ $h->employee->name }} - {{ $h->device->asset_tag }}</a>
                                    <div class="text-gray-500">{{ $h->handover_date->format('d M Y') }} - {{ $h->state() }}</div>
                                </li>
                            @empty
                                <li class="py-2 text-gray-500">No handovers yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @else
                @if ($pendingAck->isNotEmpty())
                    <div class="p-4 bg-yellow-100 text-yellow-900 rounded text-sm">
                        You have {{ $pendingAck->count() }} laptop waiting for your confirmation.
                        <a href="{{ route('handovers.show', $pendingAck->first()) }}" class="underline font-semibold">Review and confirm receipt</a>
                    </div>
                @endif

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="bg-white shadow-sm rounded p-5">
                        <h3 class="font-semibold mb-3">My laptop</h3>
                        @forelse ($handovers as $h)
                            <div class="text-sm py-2 border-t first:border-t-0">
                                <a href="{{ route('handovers.show', $h) }}" class="font-medium hover:underline">
                                    {{ $h->device->asset_tag }} - {{ $h->device->brand }} {{ $h->device->model }}
                                </a>
                                <div class="text-gray-500">Issued {{ $h->handover_date->format('d M Y') }} - {{ $h->state() }}</div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No laptop is assigned to you yet.</p>
                        @endforelse
                    </div>

                    <div class="bg-white shadow-sm rounded p-5">
                        <h3 class="font-semibold mb-3">Need help?</h3>
                        <p class="text-sm text-gray-600">
                            You have <span class="font-semibold">{{ $openIssues }}</span> unresolved issue report(s).
                        </p>
                        <div class="mt-3 flex flex-wrap gap-4 text-sm">
                            @if ($handovers->isNotEmpty())
                                <a href="{{ route('issues.create') }}" class="text-indigo-600 hover:underline">Report a problem</a>
                            @endif
                            <a href="{{ route('issues.index') }}" class="text-indigo-600 hover:underline">My reports</a>
                            <a href="{{ route('support') }}" class="text-indigo-600 hover:underline">Contact IT support</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold">Latest guides</h3>
                        <a href="{{ route('kb.index') }}" class="text-sm text-indigo-600 hover:underline">Open knowledge base</a>
                    </div>
                    <ul class="divide-y text-sm">
                        @foreach ($latestGuides as $a)
                            <li class="py-2">
                                <a href="{{ route('kb.show', $a) }}" class="font-medium hover:underline">{{ $a->title }}</a>
                                <span class="text-gray-500"> - {{ $a->category->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>