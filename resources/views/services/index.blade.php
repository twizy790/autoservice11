@extends('layouts.site')

@section('title', 'Услуги автосервиса')
@section('description', 'Полный перечень услуг автосервиса с описанием, категориями и ценами.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Услуги</p>
            <h1>Каталог работ с понятными описаниями и ценами.</h1>
            <p class="lead">Каждая услуга содержит описание, категорию и стоимость. Из карточки можно сразу перейти к онлайн-записи.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @foreach ($services as $category => $group)
                <div class="section-heading">
                    <p class="eyebrow">{{ $category }}</p>
                    <h2>{{ $category }}</h2>
                </div>
                <div class="card-grid card-grid--3 section-gap">
                    @foreach ($group as $service)
                        <article class="service-card" itemscope itemtype="https://schema.org/Service">
                            <div class="service-card__media">
                                @if ($service->image)
                                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" itemprop="image">
                                @else
                                    <div class="service-card__placeholder">{{ mb_substr($service->name, 0, 1) }}</div>
                                @endif
                            </div>
                            <div class="service-card__body">
                                <h3 itemprop="name">{{ $service->name }}</h3>
                                <p itemprop="description">{{ $service->description }}</p>
                                <div class="service-card__footer">
                                    <strong>{{ $service->price ? number_format((float) $service->price, 0, ',', ' ') . ' ₽' : 'Цена по запросу' }}</strong>
                                    <a href="{{ route('services.show', $service) }}">Подробнее</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endsection
