@if ($paginator->hasPages())
    <nav class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-5" aria-label="Pagination">
        <p class="meta-line">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="chip cursor-not-allowed opacity-40" aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="chip" rel="prev">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="chip cursor-default">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="chip chip--active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="chip">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="chip" rel="next">Next</a>
            @else
                <span class="chip cursor-not-allowed opacity-40" aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif
