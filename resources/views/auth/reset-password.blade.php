@extends('layouts.site')

@section('title', 'Сброс пароля')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <form class="form-card auth-card" method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <h1>Новый пароль</h1>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" value="{{ old('email', $request->email) }}" required>
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="password" required>
                </label>
                <label>
                    <span>Подтверждение пароля</span>
                    <input type="password" name="password_confirmation" required>
                </label>
                <button class="button button--accent" type="submit">Сохранить пароль</button>
            </form>
        </div>
    </section>
@endsection
