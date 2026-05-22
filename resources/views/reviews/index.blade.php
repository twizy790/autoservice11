@extends('layouts.site')

@section('title', 'Отзывы клиентов автосервиса')
@section('description', 'Отзывы клиентов, оценки и форма отправки нового отзыва.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Отзывы</p>
            <h1>Оценки клиентов и обратная связь после обслуживания.</h1>
            <p class="lead">Отзывы проходят модерацию и публикуются после проверки администратором.</p>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <div class="stack-list">
                @forelse ($reviews as $review)
                    <article class="review-snippet review-snippet--full" itemscope itemtype="https://schema.org/Review">
                        <div class="stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                        <p itemprop="reviewBody">{{ $review->text }}</p>
                        <strong itemprop="author">{{ $review->user?->name ?? 'Клиент автосервиса' }}</strong>
                    </article>
                @empty
                    <div class="content-card">Пока нет опубликованных отзывов.</div>
                @endforelse

                @include('partials.pager', ['paginator' => $reviews])
            </div>

            <div class="form-card">
                <h2>Добавить отзыв</h2>
                @auth
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <label>
                            <span>Оценка</span>
                            <select name="rating" required>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} из 5</option>
                                @endfor
                            </select>
                        </label>
                        <label>
                            <span>Текст отзыва</span>
                            <textarea name="text" rows="8" required>{{ old('text') }}</textarea>
                        </label>
                        <button class="button button--accent" type="submit">Отправить на модерацию</button>
                    </form>
                @else
                    <p>Чтобы оставить отзыв, войдите в аккаунт или зарегистрируйтесь.</p>
                    <div class="hero-actions">
                        <a class="button button--accent" href="{{ route('login') }}">Войти</a>
                        <a class="button button--ghost" href="{{ route('register') }}">Создать аккаунт</a>
                    </div>
                @endauth
            </div>
        </div>
    </section>
@endsection
