@if ($paginator->hasPages())
    <nav class="pager" aria-label="Навигация по страницам">
        @if ($paginator->onFirstPage())
            <span class="button button--ghost button--disabled">Назад</span>
        @else
            <a class="button button--ghost" href="{{ $paginator->previousPageUrl() }}">Назад</a>
        @endif

        <span class="pager__state">Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="button button--ghost" href="{{ $paginator->nextPageUrl() }}">Вперед</a>
        @else
            <span class="button button--ghost button--disabled">Вперед</span>
        @endif
    </nav>
@endif
