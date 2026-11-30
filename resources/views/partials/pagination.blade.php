<div class="pagination-bar">
    <span>Showing {{ $items->count() }} of {{ $items->total() }} results</span>
    <div class="page-buttons">
        @if ($items->previousPageUrl())
            <a class="btn" href="{{ $items->previousPageUrl() }}">Previous</a>
        @endif
        <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
        @if ($items->nextPageUrl())
            <a class="btn" href="{{ $items->nextPageUrl() }}">Next</a>
        @endif
    </div>
</div>
