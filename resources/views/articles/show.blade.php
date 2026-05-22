@extends('layouts.site')

@section('title', $article->seo_title ?: $article->title)
@section('description', $article->seo_description ?: ($article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 150)))

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Статья</p>
            <h1>{{ $article->title }}</h1>
            <p class="lead">{{ $article->excerpt ?: 'Полезный материал по обслуживанию и эксплуатации автомобиля.' }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <article class="content-card article-body">
                {!! nl2br(e($article->content)) !!}
            </article>
            <aside class="content-card">
                <h2>Другие материалы</h2>
                <div class="stack-list">
                    @foreach ($relatedArticles as $relatedArticle)
                        <article class="article-inline">
                            <h3><a href="{{ route('articles.show', $relatedArticle) }}">{{ $relatedArticle->title }}</a></h3>
                            <p>{{ $relatedArticle->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($relatedArticle->content), 110) }}</p>
                        </article>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection
