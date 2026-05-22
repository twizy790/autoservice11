@extends('layouts.site')

@section('title', 'О нас - автосервис с опытными специалистами')
@section('description', 'Информация об автосервисе, опыте команды и подходе к качественному обслуживанию автомобилей.')

@section('content')
    <section class="page-intro">
        <div class="container">
            <p class="eyebrow">О нас</p>
            <h1>Сервис, в котором клиент понимает, что происходит с автомобилем на каждом этапе.</h1>
            <p class="lead">Мы работаем с регламентным обслуживанием, диагностикой, ремонтом и сопровождением клиентов после визита. Команда делает ставку на точность диагностики, понятную коммуникацию и аккуратную организацию процесса.</p>
        </div>
    </section>

    <section class="section">
        <div class="container split-grid">
            <div class="content-card">
                <h2>Наш подход</h2>
                <p>Перед началом работ клиент получает понятную смету, а после обслуживания видит статус и историю обращений в личном кабинете. Это снижает количество недопониманий и делает сервис предсказуемым.</p>
                <p>Вся структура сайта заточена под практические сценарии: быстро записаться, посмотреть услуги и цены, уточнить контакты, прочитать рекомендации по эксплуатации и оставить отзыв.</p>
            </div>
            <div class="metrics-card">
                <article>
                    <strong>{{ $servicesCount }}</strong>
                    <span>активных услуг</span>
                </article>
                <article>
                    <strong>{{ $reviewsCount }}</strong>
                    <span>отзыва после модерации</span>
                </article>
                <article>
                    <strong>100%</strong>
                    <span>адаптация под мобильные устройства</span>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--muted">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Почему удобно</p>
                <h2>То, что важно клиенту ежедневно</h2>
            </div>
            <div class="card-grid card-grid--3">
                <article class="feature-card">
                    <h3>Онлайн-запись</h3>
                    <p>Выбор услуги, даты и времени без звонков и ожидания ответа.</p>
                </article>
                <article class="feature-card">
                    <h3>Личный кабинет</h3>
                    <p>История всех обращений, статусы обслуживания и контроль записей.</p>
                </article>
                <article class="feature-card">
                    <h3>Контент под SEO</h3>
                    <p>Страницы с мета-тегами, понятными URL и полезными статьями по уходу за авто.</p>
                </article>
            </div>
        </div>
    </section>
@endsection
