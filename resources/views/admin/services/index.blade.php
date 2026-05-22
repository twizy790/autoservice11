@extends('layouts.admin')

@section('title', 'Админ-панель: услуги')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--inline">
                <div>
                    <p class="eyebrow">Услуги</p>
                    <h1>Каталог услуг</h1>
                </div>
                <a class="button button--accent" href="{{ route('admin.services.create') }}">Добавить услугу</a>
            </div>

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Цена</th>
                            <th>Статус</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td>{{ $service->name }}</td>
                                <td>{{ $service->category }}</td>
                                <td>{{ $service->price ? number_format((float) $service->price, 0, ',', ' ') . ' ₽' : 'По запросу' }}</td>
                                <td>{{ $service->is_active ? 'Активна' : 'Скрыта' }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('admin.services.edit', $service) }}">Изменить</a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('partials.pager', ['paginator' => $services])
        </div>
    </section>
@endsection
