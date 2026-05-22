@extends('layouts.site')

@section('title', 'Вход в личный кабинет')
@section('description', 'Авторизация клиента или администратора автосервиса.')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <form class="form-card auth-card" method="POST" action="{{ route('login') }}">
                @csrf
                <h1>Вход</h1>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="password" required>
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="remember">
                    <span>Запомнить меня</span>
                </label>
                <button class="button button--accent" type="submit">Войти</button>
                <div class="auth-links">
                    <a href="{{ route('password.request') }}">Забыли пароль?</a>
                    <a href="{{ route('register') }}">Создать аккаунт</a>
                </div>
            </form>
        </div>
    </section>
@endsection
