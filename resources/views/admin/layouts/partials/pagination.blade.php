@if ($paginator->hasPages())
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link border-0 shadow-none">
                        <i class="ti ti-chevron-left ti-xs"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link border-0 shadow-none" href="{{ $paginator->appends(request()->query())->previousPageUrl() }}" rel="prev">
                        <i class="ti ti-chevron-left ti-xs"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link border-0 shadow-none">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link border-0 shadow-none bg-primary">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link border-0 shadow-none" href="{{ $paginator->appends(request()->query())->url($page) }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link border-0 shadow-none" href="{{ $paginator->appends(request()->query())->nextPageUrl() }}" rel="next">
                        <i class="ti ti-chevron-right ti-xs"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link border-0 shadow-none">
                        <i class="ti ti-chevron-right ti-xs"></i>
                    </span>
                </li>
            @endif
        </ul>
        
        {{-- Pagination Info --}}
        <div class="text-center mt-2">
            <small class="text-muted">
                Showing {{ $paginator->firstItem() ?? 0 }} to {{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} results
            </small>
        </div>
    </nav>
@endif
