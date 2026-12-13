<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit article</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('kb.update', $article) }}" class="bg-white p-6 shadow-sm rounded">
                @method('PUT')
                @include('kb._form')
            </form>
        </div>
    </div>
</x-app-layout>