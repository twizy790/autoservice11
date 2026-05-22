@extends('layouts.site')

@section('title', 'Автосервис с онлайн-записью и прозрачными ценами')
@section('description', 'Современный сайт автосервиса: услуги, новости, акции, отзывы и онлайн-запись на обслуживание.')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Современный автосервис</p>
                <h1>Техническое обслуживание, диагностика и ремонт без лишней суеты.</h1>
                <p class="lead">Принимаем онлайн-записи, показываем стоимость заранее и сопровождаем клиента до завершения обслуживания.</p>
                <div class="hero-actions">
                    <a class="button button--accent" href="{{ route('appointments.create') }}">Записаться онлайн</a>
                    <a class="button button--ghost" href="{{ route('services.index') }}">Посмотреть услуги</a>
                </div>
            </div>
            <div class="hero-panel">
                <div class="hero-panel__card">
                    <span>Актуально</span>
                    <strong>Экспресс-диагностика подвески и тормозной системы</strong>
                    <p>Быстрая проверка перед поездками и сезонной сменой резины.</p>
                </div>
                <div class="stats-grid">
                    <article>
                        <strong>{{ $stats['services'] }}</strong>
                        <span>услуг в каталоге</span>
                    </article>
                    <article>
                        <strong>{{ $stats['appointments'] }}</strong>
                        <span>записей обработано</span>
                    </article>
                    <article>
                        <strong>{{ $stats['reviews'] }}</strong>
                        <span>проверенных отзывов</span>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Предложения</p>
                <h2>Что получает клиент</h2>
            </div>
            <div class="card-grid card-grid--3">
                @foreach ($offers as $offer)
                    <article class="feature-card">
                        <h3>{{ $offer['title'] }}</h3>
                        <p>{{ $offer['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--muted">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Услуги</p>
                <h2>Популярные направления обслуживания</h2>
            </div>
            <div class="card-grid card-grid--3">
                @foreach ($services as $service)
                    <article class="service-card" itemscope itemtype="https://schema.org/Service">
                        <div class="service-card__media">
                            @if ($service->image)
                                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" itemprop="image">
                            @else
                                <div class="service-card__placeholder">{{ mb_substr($service->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <div class="service-card__body">
                            <p class="card-kicker">{{ $service->category ?: 'Обслуживание' }}</p>
                            <h3 itemprop="name">{{ $service->name }}</h3>
                            <p itemprop="description">{{ $service->description }}</p>
                            <div class="service-card__footer">
                                <strong itemprop="offers">{{ $service->price ? number_format((float) $service->price, 0, ',', ' ') . ' ₽' : 'Цена по запросу' }}</strong>
                                <a href="{{ route('services.show', $service) }}">Подробнее</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <div>
                <div class="section-heading">
                    <p class="eyebrow">Полезные статьи</p>
                    <h2>Советы по уходу за автомобилем</h2>
                </div>
                <div class="stack-list">
                    @forelse ($articles as $article)
                        <article class="article-inline">
                            <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
                            <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 160) }}</p>
                        </article>
                    @empty
                        <p>Статьи появятся после публикации в административной панели.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <div class="section-heading">
                    <p class="eyebrow">Отзывы</p>
                    <h2>Что говорят клиенты</h2>
                </div>
                <div class="stack-list">
                    @forelse ($reviews as $review)
                        <article class="review-snippet" itemscope itemtype="https://schema.org/Review">
                            <div class="stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                            <p itemprop="reviewBody">{{ $review->text }}</p>
                            <strong itemprop="author">{{ $review->user?->name ?? 'Клиент автосервиса' }}</strong>
                        </article>
                    @empty
                        <p>Первые отзывы появятся после модерации.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
