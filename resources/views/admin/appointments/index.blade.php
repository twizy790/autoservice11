@extends('layouts.admin')

@section('title', 'Админ-панель: записи')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Записи</p>
                <h1>Управление записями клиентов</h1>
            </div>

            <form class="filter-bar" method="GET" action="{{ route('admin.appointments.index') }}">
                <select name="status">
                    <option value="">Все статусы</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="button button--ghost" type="submit">Фильтровать</button>
            </form>

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Клиент</th>
                            <th>Услуга</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment)
                            <tr>
                                <td>
                                    {{ $appointment->customer_name }}
                                    <div class="table-meta">{{ $appointment->customer_phone }}</div>
                                </td>
                                <td>{{ $appointment->service?->name }}</td>
                                <td>{{ $appointment->appointment_date?->format('d.m.Y') }} {{ substr($appointment->appointment_time, 0, 5) }}</td>
                                <td>{{ $statuses[$appointment->status] ?? $appointment->status }}</td>
                                <td><a href="{{ route('admin.appointments.edit', $appointment) }}">Открыть</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('partials.pager', ['paginator' => $appointments])
        </div>
    </section>
@endsection
