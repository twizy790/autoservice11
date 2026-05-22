@extends('layouts.admin')

@section('title', 'Админ-панель: сводка')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Сводка</p>
                <h1>Основные показатели автосервиса</h1>
            </div>
            <div class="stats-grid stats-grid--admin">
                <article><strong>{{ $stats['services'] }}</strong><span>услуг</span></article>
                <article><strong>{{ $stats['appointments'] }}</strong><span>записей</span></article>
                <article><strong>{{ $stats['pending_reviews'] }}</strong><span>отзывов на модерации</span></article>
                <article><strong>{{ $stats['clients'] }}</strong><span>клиентов</span></article>
                <article><strong>{{ $stats['subscribers'] }}</strong><span>подписок</span></article>
                <article><strong>{{ number_format($stats['revenue'], 0, ',', ' ') }} ₽</strong><span>оценка завершенных продаж</span></article>
            </div>
        </div>
    </section>

    <section class="section section--muted">
        <div class="container split-grid">
            <div class="content-card">
                <h2>Последние записи</h2>
                <div class="stack-list">
                    @foreach ($recentAppointments as $appointment)
                        <article class="list-row">
                            <div>
                                <strong>{{ $appointment->customer_name }}</strong>
                                <p>{{ $appointment->service?->name }} • {{ $appointment->appointment_date?->format('d.m.Y') }} {{ substr($appointment->appointment_time, 0, 5) }}</p>
                            </div>
                            <span class="status-badge status-badge--{{ $appointment->status }}">{{ \App\Models\Appointment::statuses()[$appointment->status] ?? $appointment->status }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
            <div class="content-card">
                <h2>Последние отзывы</h2>
                <div class="stack-list">
                    @foreach ($latestReviews as $review)
                        <article class="list-row list-row--start">
                            <div>
                                <strong>{{ $review->user?->name ?? 'Пользователь' }}</strong>
                                <p>{{ \Illuminate\Support\Str::limit($review->text, 120) }}</p>
                            </div>
                            <span class="status-badge {{ $review->is_visible ? 'status-badge--completed' : 'status-badge--new' }}">
                                {{ $review->is_visible ? 'Показан' : 'Модерация' }}
                            </span>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
