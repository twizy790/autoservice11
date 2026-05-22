@extends('layouts.site')

@section('title', 'Подтверждение e-mail')

@section('content')
    <section class="section">
        <div class="container auth-shell">
            <div class="form-card auth-card">
                <h1>Подтвердите адрес электронной почты</h1>
                <p>На ваш e-mail отправлена ссылка для подтверждения. Если письмо не пришло, запросите отправку повторно.</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="button button--accent" type="submit">Отправить письмо повторно</button>
                </form>
            </div>
        </div>
    </section>
@endsection
