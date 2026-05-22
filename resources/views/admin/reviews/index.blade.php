@extends('layouts.admin')

@section('title', 'Админ-панель: отзывы')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Отзывы</p>
                <h1>Модерация и публикация отзывов</h1>
            </div>
            <div class="stack-list">
                @foreach ($reviews as $review)
                    <article class="form-card">
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                            @csrf
                            @method('PUT')
                            <div class="content-card__row">
                                <h2>{{ $review->user?->name ?? 'Пользователь' }}</h2>
                                <span class="status-badge {{ $review->is_visible ? 'status-badge--completed' : 'status-badge--new' }}">
                                    {{ $review->is_visible ? 'Опубликован' : 'Модерация' }}
                                </span>
                            </div>
                            <div class="form-grid">
                                <label>
                                    <span>Оценка</span>
                                    <select name="rating">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" @selected(old('rating', $review->rating) == $i)>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </label>
                                <label class="form-grid__wide">
                                    <span>Текст</span>
                                    <textarea name="text" rows="5">{{ old('text', $review->text) }}</textarea>
                                </label>
                                <label class="checkbox">
                                    <input type="hidden" name="is_visible" value="0">
                                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $review->is_visible))>
                                    <span>Показывать на сайте</span>
                                </label>
                            </div>
                            <button class="button button--accent" type="submit">Сохранить</button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="section-gap">
                            @csrf
                            @method('DELETE')
                            <button class="button button--danger" type="submit">Удалить</button>
                        </form>
                    </article>
                @endforeach
            </div>
            @include('partials.pager', ['paginator' => $reviews])
        </div>
    </section>
@endsection
