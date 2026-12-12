<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit handover</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('handovers.update', $handover) }}" class="bg-white p-6 shadow-sm rounded">
                @method('PUT')
                @include('handovers._form')
            </form>
        </div>
    </div>
</x-app-layout>