@extends('layouts.site')

@section('title', 'Регистрация в автосервисе')
@section('description', 'Регистрация клиента для доступа к личному кабинету и истории записей.')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <form class="form-card auth-card" method="POST" action="{{ route('register') }}">
                @csrf
                <h1>Регистрация</h1>
                <label>
                    <span>Имя</span>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                </label>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="password" required>
                </label>
                <label>
                    <span>Подтверждение пароля</span>
                    <input type="password" name="password_confirmation" required>
                </label>
                <button class="button button--accent" type="submit">Создать аккаунт</button>
                <div class="auth-links">
                    <a href="{{ route('login') }}">Уже есть аккаунт?</a>
                </div>
            </form>
        </div>
    </section>
@endsection
