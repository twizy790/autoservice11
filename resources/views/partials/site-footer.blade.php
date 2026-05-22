<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="eyebrow">Автосервис полного цикла</p>
            <h2>Обслуживание без лишней бюрократии и ожиданий.</h2>
            <p class="footer-text">Онлайн-запись, прозрачные цены, удобный личный кабинет и контроль статусов обслуживания.</p>
        </div>
        <div>
            <h3>Контакты</h3>
            <ul class="footer-list">
                <li>{{ $siteSettings?->phone ?? '+7 (900) 000-00-00' }}</li>
                <li>{{ $siteSettings?->email ?? 'service@example.com' }}</li>
                <li>{{ $siteSettings?->address ?? 'Адрес будет добавлен в панели администратора' }}</li>
            </ul>
        </div>
        <div>
            <h3>Новости и акции</h3>
            <form action="{{ route('subscribers.store') }}" method="POST" class="subscribe-form">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Ваш e-mail" required>
                <button class="button button--accent" type="submit">Подписаться</button>
            </form>
        </div>
    </div>
</footer>
