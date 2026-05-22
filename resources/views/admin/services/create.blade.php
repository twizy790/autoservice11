@extends('layouts.admin')

@section('title', 'Админ-панель: новая услуга')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.services.store') }}">
                @csrf
                <h1>Новая услуга</h1>
                @include('admin.services._form')
                <button class="button button--accent" type="submit">Сохранить услугу</button>
            </form>
        </div>
    </section>
@endsection
