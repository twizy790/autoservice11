<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand-mark" href="{{ route('home') }}">
            <span class="brand-mark__top">AUTO</span>
            <span class="brand-mark__bottom">SERVICE</span>
        </a>

        <nav class="site-nav" aria-label="Главное меню">
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Главная</a>
            <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')])>О нас</a>
            <a href="{{ route('services.index') }}" @class(['is-active' => request()->routeIs('services.*')])>Услуги</a>
            <a href="{{ route('appointments.create') }}" @class(['is-active' => request()->routeIs('appointments.create')])>Запись</a>
            <a href="{{ route('contacts') }}" @class(['is-active' => request()->routeIs('contacts')])>Контакты</a>
            <a href="{{ route('articles.index') }}" @class(['is-active' => request()->routeIs('articles.*')])>Полезные статьи</a>
            <a href="{{ route('reviews.index') }}" @class(['is-active' => request()->routeIs('reviews.*')])>Отзывы</a>
        </nav>

        <div class="header-actions">
            @auth
                @if(auth()->user()->isAdmin())
                    <a class="button button--ghost" href="{{ route('admin.dashboard') }}">Админка</a>
                @else
                    <a class="button button--ghost" href="{{ route('dashboard') }}">Кабинет</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="button button--ghost" type="submit">Выйти</button>
                </form>
            @else
                <a class="button button--ghost" href="{{ route('login') }}">Вход</a>
                <a class="button button--accent" href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</header>
