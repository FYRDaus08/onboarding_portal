<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Report a problem</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($devices->isEmpty())
                <div class="bg-white p-6 shadow-sm rounded text-sm">
                    You have no laptop assigned to you right now, so there is nothing to report.
                    If you should have one, please ask IT to record your handover.
                </div>
            @else
                <form method="POST" action="{{ route('issues.store') }}" class="bg-white p-6 shadow-sm rounded">
                    @include('issues._form')
                </form>
            @endif
        </div>
    </div>
</x-app-layout>