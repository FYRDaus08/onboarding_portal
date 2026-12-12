<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add device</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('devices.store') }}" class="bg-white p-6 shadow-sm rounded">
                @include('devices._form', ['device' => null])
            </form>
        </div>
    </div>
</x-app-layout>