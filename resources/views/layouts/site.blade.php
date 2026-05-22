<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Современный автосервис полного цикла')</title>
    <meta name="description" content="@yield('description', 'Автосервис с онлайн-записью, прозрачными ценами, личным кабинетом и профессиональным обслуживанием.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
    @yield('head')
</head>
<body>
    @include('partials.site-header')

    <main class="site-shell">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.site-footer')

    @php($callPhone = $siteSettings?->phone ?? '+7 (900) 000-00-00')
    <a class="call-fab" href="tel:{{ preg_replace('/[^0-9+]/', '', $callPhone) }}">
        Позвонить
    </a>
</body>
</html>
