@if ($paginator->hasPages())
    <nav class="pager" aria-label="Navigasi halaman">
        <span>
            @if (method_exists($paginator, 'total'))
                Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}
            @else
                Halaman {{ $paginator->currentPage() }}
            @endif
        </span>
        <ul>
            <li class="{{ $paginator->onFirstPage() ? 'is-disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span class="page" aria-hidden="true">&lsaquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">&lsaquo;</a>
                @endif
            </li>
            @isset($elements)
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="is-disabled"><span class="page">{{ $element }}</span></li>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li aria-current="page"><span class="page">{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endisset
            <li class="{{ $paginator->hasMorePages() ? '' : 'is-disabled' }}">
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">&rsaquo;</a>
                @else
                    <span class="page" aria-hidden="true">&rsaquo;</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
