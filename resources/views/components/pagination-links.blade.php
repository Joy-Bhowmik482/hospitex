@if ($paginator->hasPages())
    <nav class="listing-pagination-nav" role="navigation" aria-label="Pagination">
        <div class="listing-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="listing-page-link is-disabled" aria-disabled="true">Previous</span>
            @else
                <a class="listing-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="listing-page-ellipsis" aria-hidden="true">{{ $element }}</span>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="listing-page-link is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="listing-page-link" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="listing-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span class="listing-page-link is-disabled" aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif
