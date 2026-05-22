@extends('layouts.site')

@section('title', 'Подтверждение пароля')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <form class="form-card auth-card" method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <h1>Подтвердите пароль</h1>
                <p>Введите текущий пароль для продолжения.</p>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="password" required>
                </label>
                <button class="button button--accent" type="submit">Подтвердить</button>
            </form>
        </div>
    </section>
@endsection
