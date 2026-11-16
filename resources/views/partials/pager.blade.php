{{-- Simple Previous / Next links for a paginated list. --}}
@if ($paginator->hasPages())
    <div class="pager">
        @if ($paginator->onFirstPage())
            <span class="pager__link pager__link--off">Previous</span>
        @else
            <a class="pager__link" href="{{ $paginator->previousPageUrl() }}">Previous</a>
        @endif

        <span class="muted">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="pager__link" href="{{ $paginator->nextPageUrl() }}">Next</a>
        @else
            <span class="pager__link pager__link--off">Next</span>
        @endif
    </div>
@endif
