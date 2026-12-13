<?php

namespace App\Http\Controllers;

use App\Models\KbArticle;
use App\Models\KbCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KbArticleController extends Controller
{
    private const STATUSES = ['published', 'draft'];

    // Employees see published articles only; admins see drafts too
    public function index(Request $request)
    {
        $isAdmin = $request->user()->role === 'admin';

        $articles = KbArticle::with('category')
            ->when(! $isAdmin, fn ($q) => $q->where('status', 'published'))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('kb.index', [
            'articles'   => $articles,
            'categories' => KbCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, KbArticle $article)
    {
        abort_if($request->user()->role !== 'admin' && $article->status !== 'published', 404);

        return view('kb.show', ['article' => $article->load(['category', 'author'])]);
    }

    public function create()
    {
        return view('kb.create', [
            'article'    => null,
            'categories' => KbCategory::orderBy('name')->get(),
            'statuses'   => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $article = KbArticle::create($this->validated($request) + ['author_id' => $request->user()->id]);

        return redirect()->route('kb.show', $article)->with('status', 'Article created.');
    }

    public function edit(KbArticle $article)
    {
        return view('kb.edit', [
            'article'    => $article,
            'categories' => KbCategory::orderBy('name')->get(),
            'statuses'   => self::STATUSES,
        ]);
    }

    public function update(Request $request, KbArticle $article)
    {
        $article->update($this->validated($request));

        return redirect()->route('kb.show', $article)->with('status', 'Article updated.');
    }

    public function destroy(KbArticle $article)
    {
        $article->delete();

        return redirect()->route('kb.index')->with('status', 'Article deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:kb_categories,id'],
            'title'       => ['required', 'string', 'max:150'],
            'body'        => ['required', 'string', 'max:20000'],
            'status'      => ['required', Rule::in(self::STATUSES)],
        ]);
    }
}