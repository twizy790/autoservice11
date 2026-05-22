@extends('layouts.site')

@section('title', $service->name . ' - услуги автосервиса')
@section('description', \Illuminate\Support\Str::limit($service->description, 150))

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">{{ $service->category ?: 'Услуга' }}</p>
            <h1>{{ $service->name }}</h1>
            <p class="lead">{{ $service->description }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <div class="content-card">
                <h2>Описание услуги</h2>
                <p>{{ $service->description }}</p>
                <div class="price-line">
                    <span>Стоимость</span>
                    <strong>{{ $service->price ? number_format((float) $service->price, 0, ',', ' ') . ' ₽' : 'Уточняется после диагностики' }}</strong>
                </div>
                <div class="hero-actions">
                    <a class="button button--accent" href="{{ route('appointments.create', ['service' => $service->id]) }}">Записаться на услугу</a>
                    <a class="button button--ghost" href="{{ route('services.index') }}">Вернуться в каталог</a>
                </div>
            </div>
            <div class="service-visual">
                @if ($service->image)
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}">
                @else
                    <div class="service-card__placeholder service-card__placeholder--large">{{ mb_substr($service->name, 0, 1) }}</div>
                @endif
            </div>
        </div>
    </section>

    @if ($relatedServices->isNotEmpty())
        <section class="section section--muted">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Похожие услуги</p>
                    <h2>Также может понадобиться</h2>
                </div>
                <div class="card-grid card-grid--3">
                    @foreach ($relatedServices as $relatedService)
                        <article class="feature-card">
                            <h3>{{ $relatedService->name }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($relatedService->description, 130) }}</p>
                            <a href="{{ route('services.show', $relatedService) }}">Открыть услугу</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
