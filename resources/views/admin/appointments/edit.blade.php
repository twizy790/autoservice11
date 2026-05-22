@extends('layouts.admin')

@section('title', 'Админ-панель: запись клиента')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
                @csrf
                @method('PUT')
                <h1>Запись клиента</h1>
                <div class="content-card content-card--compact">
                    <p><strong>Клиент:</strong> {{ $appointment->customer_name }}</p>
                    <p><strong>Телефон:</strong> {{ $appointment->customer_phone }}</p>
                    <p><strong>E-mail:</strong> {{ $appointment->customer_email ?: 'Не указан' }}</p>
                    <p><strong>Автомобиль:</strong> {{ $appointment->car_model ?: 'Не указан' }}</p>
                    <p><strong>Услуга:</strong> {{ $appointment->service?->name }}</p>
                </div>
                <div class="form-grid">
                    <label>
                        <span>Дата</span>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date', optional($appointment->appointment_date)->format('Y-m-d')) }}" required>
                    </label>
                    <label>
                        <span>Время</span>
                        <input type="time" name="appointment_time" value="{{ old('appointment_time', substr($appointment->appointment_time, 0, 5)) }}" required>
                    </label>
                    <label>
                        <span>Статус</span>
                        <select name="status" required>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $appointment->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="form-grid__wide">
                        <span>Комментарий</span>
                        <textarea name="notes" rows="6">{{ old('notes', $appointment->notes) }}</textarea>
                    </label>
                </div>
                <button class="button button--accent" type="submit">Сохранить изменения</button>
            </form>
        </div>
    </section>
@endsection
