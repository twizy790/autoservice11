<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель автосервиса')</title>
    <meta name="description" content="Административная панель управления автосервисом.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="container admin-header__inner">
            <a class="brand-mark" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark__top">AUTO</span>
                <span class="brand-mark__bottom">SERVICE</span>
            </a>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>Сводка</a>
                <a href="{{ route('admin.services.index') }}" @class(['is-active' => request()->routeIs('admin.services.*')])>Услуги</a>
                <a href="{{ route('admin.appointments.index') }}" @class(['is-active' => request()->routeIs('admin.appointments.*')])>Записи</a>
                <a href="{{ route('admin.articles.index') }}" @class(['is-active' => request()->routeIs('admin.articles.*')])>Статьи</a>
                <a href="{{ route('admin.reviews.index') }}" @class(['is-active' => request()->routeIs('admin.reviews.*')])>Отзывы</a>
                <a href="{{ route('admin.settings.edit') }}" @class(['is-active' => request()->routeIs('admin.settings.*')])>Контакты</a>
                <a href="{{ route('home') }}">Сайт</a>
            </nav>
        </div>
    </header>

    <main class="site-shell admin-shell">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
