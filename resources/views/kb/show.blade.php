<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $article->title }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded">
                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                    <span class="px-2 py-1 rounded bg-indigo-100 text-indigo-800">{{ $article->category->name }}</span>
                    @if ($article->status === 'draft')
                        <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800">Draft</span>
                    @endif
                    <span>Updated {{ $article->updated_at->format('d M Y') }}</span>
                </div>

                <div class="kb-body mt-4 text-sm text-gray-800">
                    {!! \Illuminate\Support\Str::markdown($article->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-4 text-sm">
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('kb.edit', $article) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('kb.destroy', $article) }}"
                              onsubmit="return confirm('Delete this article? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    @endif
                    <a href="{{ route('kb.index') }}" class="text-gray-600 hover:underline">Back to knowledge base</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>