@extends('layouts.admin')

@section('title', 'Админ-панель: новая статья')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.articles.store') }}">
                @csrf
                <h1>Новая статья</h1>
                @include('admin.articles._form')
                <button class="button button--accent" type="submit">Сохранить статью</button>
            </form>
        </div>
    </section>
@endsection
