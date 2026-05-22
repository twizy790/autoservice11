@extends('layouts.admin')

@section('title', 'Админ-панель: статьи')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--inline">
                <div>
                    <p class="eyebrow">Статьи</p>
                    <h1>Контент для блога и SEO</h1>
                </div>
                <a class="button button--accent" href="{{ route('admin.articles.create') }}">Новая статья</a>
            </div>
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Заголовок</th>
                            <th>Публикация</th>
                            <th>Статус</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td>{{ $article->title }}</td>
                                <td>{{ optional($article->published_at)->format('d.m.Y') ?: 'Не задана' }}</td>
                                <td>{{ $article->is_published ? 'Опубликована' : 'Черновик' }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('admin.articles.edit', $article) }}">Изменить</a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pager', ['paginator' => $articles])
        </div>
    </section>
@endsection
