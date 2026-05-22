@extends('layouts.admin')

@section('title', 'Админ-панель: контакты и настройки')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')
                <h1>Контакты и кнопка звонка</h1>
                <div class="form-grid">
                    <label>
                        <span>Телефон</span>
                        <input type="text" name="phone" value="{{ old('phone', $settings->phone) }}" required>
                    </label>
                    <label>
                        <span>E-mail</span>
                        <input type="email" name="email" value="{{ old('email', $settings->email) }}" required>
                    </label>
                    <label class="form-grid__wide">
                        <span>Адрес</span>
                        <input type="text" name="address" value="{{ old('address', $settings->address) }}" required>
                    </label>
                    <label class="form-grid__wide">
                        <span>Режим работы</span>
                        <textarea name="working_hours" rows="4" required>{{ old('working_hours', $settings->working_hours) }}</textarea>
                    </label>
                    <label class="form-grid__wide">
                        <span>Код iframe карты</span>
                        <textarea name="map_iframe" rows="6">{{ old('map_iframe', $settings->map_iframe) }}</textarea>
                    </label>
                </div>
                <button class="button button--accent" type="submit">Сохранить настройки</button>
            </form>
        </div>
    </section>
@endsection
