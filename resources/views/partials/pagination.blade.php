@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Halaman">
        <span>
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }}
            dari {{ $paginator->total() }}
        </span>

        <span class="links">
            @if ($paginator->onFirstPage())
                <span class="btn btn-ghost btn-sm" aria-disabled="true" style="opacity:.5">Sebelumnya</span>
            @else
                <a class="btn btn-ghost btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            <span class="btn btn-sm" style="background:transparent">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a class="btn btn-ghost btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="btn btn-ghost btn-sm" aria-disabled="true" style="opacity:.5">Berikutnya</span>
            @endif
        </span>
    </nav>
@endif
