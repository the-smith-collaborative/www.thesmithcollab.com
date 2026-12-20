@if ($paginator->hasPages())
    <nav class="ad-pager" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="ad-btn quiet" aria-disabled="true">Newer</span>
        @else
            <a class="ad-btn quiet" href="{{ $paginator->previousPageUrl() }}" rel="prev">Newer</a>
        @endif
        <span class="ad-hint" style="align-self:center">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="ad-btn quiet" href="{{ $paginator->nextPageUrl() }}" rel="next">Older</a>
        @else
            <span class="ad-btn quiet" aria-disabled="true">Older</span>
        @endif
    </nav>
@endif
