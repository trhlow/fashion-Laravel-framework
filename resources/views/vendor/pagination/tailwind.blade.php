{{-- Laravel tự dùng view này cho mọi {{ $items->links() }} --}}
@if ($paginator->hasPages())
    @php($box = 'grid h-11 min-w-11 place-items-center rounded-md border px-3')
    <nav aria-label="Phân trang" class="flex flex-wrap items-center justify-between gap-4 text-sm">
        <p class="text-muted">Hiển thị {{ $paginator->firstItem() ?? 0 }} – {{ $paginator->lastItem() ?? 0 }} trong {{ $paginator->total() }} kết quả</p>
        <div class="flex flex-wrap gap-2">
            @if ($paginator->onFirstPage())
                <span aria-hidden="true" class="{{ $box }} border-line opacity-40">←</span>
            @else
                <a rel="prev" href="{{ $paginator->previousPageUrl() }}" aria-label="Trang trước" class="{{ $box }} border-line hover:border-ink">←</a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="grid h-11 place-items-center px-1">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="{{ $box }} border-ink bg-ink font-bold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Trang {{ $page }}" class="{{ $box }} border-line hover:border-ink">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a rel="next" href="{{ $paginator->nextPageUrl() }}" aria-label="Trang sau" class="{{ $box }} border-line hover:border-ink">→</a>
            @else
                <span aria-hidden="true" class="{{ $box }} border-line opacity-40">→</span>
            @endif
        </div>
    </nav>
@endif
