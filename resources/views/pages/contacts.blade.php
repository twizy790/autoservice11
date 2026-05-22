@extends('layouts.site')

@section('title', 'Контакты автосервиса')
@section('description', 'Контакты, режим работы, адрес и схема проезда автосервиса.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Контакты</p>
            <h1>Свяжитесь с менеджером или приезжайте по записи.</h1>
            <p class="lead">На всех страницах доступна кнопка быстрого звонка, а ниже собраны контакты, режим работы и карта расположения.</p>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <div class="content-card">
                <h2>Контактная информация</h2>
                <ul class="contact-list">
                    <li><strong>Телефон:</strong> {{ $siteSettings?->phone ?? '+7 (900) 000-00-00' }}</li>
                    <li><strong>Email:</strong> {{ $siteSettings?->email ?? 'service@example.com' }}</li>
                    <li><strong>Адрес:</strong> {{ $siteSettings?->address ?? 'Добавьте адрес в настройках сайта' }}</li>
                    <li><strong>Режим работы:</strong> {{ $siteSettings?->working_hours ?? 'Ежедневно, 09:00-20:00' }}</li>
                </ul>
                <div class="hero-actions">
                    <a class="button button--accent" href="{{ route('appointments.create') }}">Записаться</a>
                    <a class="button button--ghost" href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings?->phone ?? '+79000000000') }}">Позвонить</a>
                </div>
            </div>
            <div class="map-card">
                @if ($siteSettings?->map_iframe)
                    {!! $siteSettings->map_iframe !!}
                @else
                    <div class="map-placeholder">Добавьте карту в настройках административной панели.</div>
                @endif
            </div>
        </div>
    </section>
@endsection
