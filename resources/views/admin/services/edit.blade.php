@extends('layouts.admin')

@section('title', 'Админ-панель: редактирование услуги')

@section('content')
    <section class="section">
        <div class="container form-shell">
            <form class="form-card" method="POST" action="{{ route('admin.services.update', $service) }}">
                @csrf
                @method('PUT')
                <h1>Редактирование услуги</h1>
                @include('admin.services._form')
                <button class="button button--accent" type="submit">Обновить услугу</button>
            </form>
        </div>
    </section>
@endsection
