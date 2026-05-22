@extends('layouts.site')

@section('title', 'Онлайн-запись на обслуживание')
@section('description', 'Онлайн-запись в автосервис с выбором услуги, даты и времени.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Запись</p>
            <h1>Оформите запись на обслуживание онлайн.</h1>
            <p class="lead">Выберите услугу, удобную дату и время. После отправки менеджер свяжется с вами для подтверждения.</p>
        </div>
    </section>

    <section class="section">
        <div class="container form-shell">
            <form class="form-card" action="{{ route('appointments.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <label>
                        <span>Услуга</span>
                        <select name="service_id" required>
                            <option value="">Выберите услугу</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected(old('service_id', $selectedServiceId) == $service->id)>
                                    {{ $service->name }}{{ $service->price ? ' - ' . number_format((float) $service->price, 0, ',', ' ') . ' ₽' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span>Дата</span>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required>
                    </label>
                    <label>
                        <span>Время</span>
                        <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required>
                    </label>
                    <label>
                        <span>Имя</span>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                    </label>
                    <label>
                        <span>Телефон</span>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required>
                    </label>
                    <label>
                        <span>E-mail</span>
                        <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}">
                    </label>
                    <label>
                        <span>Автомобиль</span>
                        <input type="text" name="car_model" value="{{ old('car_model') }}" placeholder="Например, Kia Rio 2020">
                    </label>
                    <label class="form-grid__wide">
                        <span>Комментарий</span>
                        <textarea name="notes" rows="5" placeholder="Опишите проблему или пожелания">{{ old('notes') }}</textarea>
                    </label>
                </div>
                <button class="button button--accent" type="submit">Отправить заявку</button>
            </form>
        </div>
    </section>
@endsection
