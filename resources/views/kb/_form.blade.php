@csrf
<div class="space-y-4">
    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
            :value="old('title', $article?->title)" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $article?->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status (draft articles are hidden from employees)" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected(old('status', $article?->status ?? 'published') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="body" value="Content (Markdown: ## Heading, - bullet, 1. numbered, **bold**)" />
        <textarea id="body" name="body" rows="16"
                  class="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm">{{ old('body', $article?->body) }}</textarea>
        <x-input-error :messages="$errors->get('body')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>Save</x-primary-button>
        <a href="{{ route('kb.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
    </div>
</div>