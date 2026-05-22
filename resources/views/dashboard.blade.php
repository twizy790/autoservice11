@extends('layouts.site')

@section('title', 'Личный кабинет клиента')
@section('description', 'Личный кабинет клиента с историей записей и статусами обслуживания.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Кабинет</p>
            <h1>{{ auth()->user()->name }}, ваши обращения под контролем.</h1>
            <p class="lead">Отсюда можно перейти к истории записей, профилю и созданию новой онлайн-заявки.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="hero-actions">
                <a class="button button--accent" href="{{ route('appointments.create') }}">Новая запись</a>
                <a class="button button--ghost" href="{{ route('appointments.index') }}">Все записи</a>
                <a class="button button--ghost" href="{{ route('profile.edit') }}">Профиль</a>
            </div>
            <div class="stack-list section-gap">
                @forelse ($appointments as $appointment)
                    <article class="content-card">
                        <div class="content-card__row">
                            <div>
                                <h2>{{ $appointment->service?->name }}</h2>
                                <p>{{ $appointment->appointment_date?->format('d.m.Y') }} в {{ substr($appointment->appointment_time, 0, 5) }}</p>
                            </div>
                            <span class="status-badge status-badge--{{ $appointment->status }}">{{ $statuses[$appointment->status] ?? $appointment->status }}</span>
                        </div>
                    </article>
                @empty
                    <article class="content-card">
                        <p>Записей пока нет. Начните с первой онлайн-заявки.</p>
                    </article>
                @endforelse
            </div>
            @include('partials.pager', ['paginator' => $appointments])
        </div>
    </section>
@endsection
