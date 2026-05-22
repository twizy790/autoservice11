@extends('layouts.admin')

@section('title', 'Админ-панель: редактирование статьи')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.articles.update', $article) }}">
                @csrf
                @method('PUT')
                <h1>Редактирование статьи</h1>
                @include('admin.articles._form')
                <button class="button button--accent" type="submit">Обновить статью</button>
            </form>
        </div>
    </section>
@endsection
