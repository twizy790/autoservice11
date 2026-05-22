@extends('layouts.site')

@section('title', 'Мои записи на обслуживание')
@section('description', 'История записей клиента и статусы обслуживания в личном кабинете.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Личный кабинет</p>
            <h1>История ваших записей</h1>
            <p class="lead">Здесь отображаются все обращения, их статус и дата визита.</p>
        </div>
    </section>

    <section class="section">
        <div class="container stack-list">
            @forelse ($appointments as $appointment)
                <article class="content-card">
                    <div class="content-card__row">
                        <div>
                            <h2>{{ $appointment->service?->name }}</h2>
                            <p>{{ $appointment->appointment_date?->format('d.m.Y') }} в {{ substr($appointment->appointment_time, 0, 5) }}</p>
                            <p>{{ $appointment->notes ?: 'Комментарий не добавлен.' }}</p>
                        </div>
                        <div class="status-block">
                            <span class="status-badge status-badge--{{ $appointment->status }}">{{ $statuses[$appointment->status] ?? $appointment->status }}</span>
                            @if (in_array($appointment->status, ['new', 'confirmed'], true))
                                <form action="{{ route('appointments.cancel', $appointment) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="button button--ghost" type="submit">Отменить</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="content-card">
                    <p>Записей пока нет. Вы можете оформить первую заявку онлайн.</p>
                    <a class="button button--accent" href="{{ route('appointments.create') }}">Новая запись</a>
                </div>
            @endforelse

            @include('partials.pager', ['paginator' => $appointments])
        </div>
    </section>
@endsection
