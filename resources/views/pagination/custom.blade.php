@if ($paginator->hasPages())
<nav class="custom-pagination" role="navigation" aria-label="Navigasi Halaman" style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;margin-top:16px;border-top:1px solid var(--line);flex-wrap:wrap;gap:12px;">
    <div class="pagination-info" style="font-size:12px;color:var(--muted)">
        Menampilkan <b>{{ $paginator->firstItem() }}</b> &ndash; <b>{{ $paginator->lastItem() }}</b> dari <b>{{ $paginator->total() }}</b> data &middot; 
        Halaman <b>{{ $paginator->currentPage() }}</b> dari <b>{{ $paginator->lastPage() }}</b>
    </div>
    <div class="pagination-buttons" style="display:flex;gap:10px;align-items:center;margin-left:auto;">
        {{-- Previous Button: Tampilkan hanya jika BUKAN di halaman pertama --}}
        @if (!$paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" class="button secondary" style="padding:8px 16px;font-size:13px;display:inline-flex;align-items:center;gap:6px;" rel="prev">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg> Previous
            </a>
        @endif

        {{-- Next Button: Tampilkan hanya jika BUKAN di halaman terakhir --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="button secondary" style="padding:8px 16px;font-size:13px;display:inline-flex;align-items:center;gap:6px;" rel="next">
                Next <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        @endif
    </div>
</nav>
@endif
