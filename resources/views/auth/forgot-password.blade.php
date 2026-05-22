@extends('layouts.site')

@section('title', 'Восстановление пароля')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <form class="form-card auth-card" method="POST" action="{{ route('password.email') }}">
                @csrf
                <h1>Восстановление пароля</h1>
                <p>Укажите e-mail, и система отправит ссылку для сброса пароля.</p>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </label>
                <button class="button button--accent" type="submit">Отправить ссылку</button>
            </form>
        </div>
    </section>
@endsection
