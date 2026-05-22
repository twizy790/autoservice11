@extends('layouts.site')

@section('title', 'Полезные статьи для автовладельцев')
@section('description', 'Советы по уходу за автомобилем, профилактике и грамотному обслуживанию.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Полезные статьи</p>
            <h1>Материалы по уходу за автомобилем и профилактике.</h1>
            <p class="lead">Публикуем практические рекомендации, которые помогают поддерживать автомобиль в исправном состоянии.</p>
        </div>
    </section>

    <section class="section">
        <div class="container stack-list">
            @forelse ($articles as $article)
                <article class="article-card">
                    <p class="card-kicker">{{ optional($article->published_at)->format('d.m.Y') ?? 'Без даты публикации' }}</p>
                    <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                    <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 220) }}</p>
                    <a href="{{ route('articles.show', $article) }}">Читать статью</a>
                </article>
            @empty
                <div class="content-card">Статьи пока не опубликованы.</div>
            @endforelse

            @include('partials.pager', ['paginator' => $articles])
        </div>
    </section>
@endsection
