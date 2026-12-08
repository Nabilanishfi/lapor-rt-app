@if ($paginator->hasPages())
    <nav aria-label="Halaman daftar barang" class="mt-5 flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="tombol tombol-garis">Sebelumnya</a>
        @endif
        <span class="text-sm font-semibold text-redup">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="tombol tombol-garis">Berikutnya</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
