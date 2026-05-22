<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('articles.index', [
            'articles' => Article::query()
                ->published()
                ->latest('published_at')
                ->paginate(6),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->is_published, 404);

        return view('articles.show', [
            'article' => $article,
            'relatedArticles' => Article::query()
                ->published()
                ->whereKeyNot($article->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
