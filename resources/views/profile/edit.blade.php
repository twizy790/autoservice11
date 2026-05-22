@extends('layouts.site')

@section('title', 'Профиль пользователя')
@section('description', 'Редактирование данных профиля, смена пароля и удаление аккаунта.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">Профиль</p>
            <h1>Управление учетной записью</h1>
            <p class="lead">Измените данные профиля, обновите пароль или удалите аккаунт.</p>
        </div>
    </section>

    <section class="section">
        <div class="container stack-list">
            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
            @include('profile.partials.delete-user-form')
        </div>
    </section>
@endsection
