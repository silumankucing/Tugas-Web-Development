@if ($paginator->hasPages())
    @php
        $windowStart = max(1, $paginator->currentPage() - 2);
        $windowEnd = min($paginator->lastPage(), $paginator->currentPage() + 2);
    @endphp

    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link is-disabled" aria-disabled="true">
                    <x-icon name="chevron-left" :size="16" /> Sebelumnya
                </span>
            @else
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <x-icon name="chevron-left" :size="16" /> Sebelumnya
                </a>
            @endif

            <ul class="page-numbers">
                @if ($windowStart > 1)
                    <li>
                        <a class="page-number" href="{{ $paginator->url(1) }}">1</a>
                    </li>
                    @if ($windowStart > 2)
                        <li><span class="page-dots">&hellip;</span></li>
                    @endif
                @endif

                @foreach ($paginator->getUrlRange($windowStart, $windowEnd) as $page => $url)
                    <li>
                        @if ($page === $paginator->currentPage())
                            <span class="page-number is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-number" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    </li>
                @endforeach

                @if ($windowEnd < $paginator->lastPage())
                    @if ($windowEnd < $paginator->lastPage() - 1)
                        <li><span class="page-dots">&hellip;</span></li>
                    @endif
                    <li>
                        <a class="page-number" href="{{ $paginator->url($paginator->lastPage()) }}">
                            {{ $paginator->lastPage() }}
                        </a>
                    </li>
                @endif
            </ul>

            @if ($paginator->hasMorePages())
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                    Berikutnya <x-icon name="chevron-right" :size="16" />
                </a>
            @else
                <span class="page-link is-disabled" aria-disabled="true">
                    Berikutnya <x-icon name="chevron-right" :size="16" />
                </span>
            @endif
        </div>

        <p class="pagination-summary">
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} data
        </p>
    </nav>
@endif
