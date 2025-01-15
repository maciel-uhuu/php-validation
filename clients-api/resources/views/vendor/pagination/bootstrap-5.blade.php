@if ($paginator->hasPages())
    <nav>
        <ul class="pagination">
            {{-- Botão de anterior --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="Anterior">
                    <span class="page-link" aria-hidden="true">&lsaquo; {{ __('pagination.previous') }}</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior">
                        &lsaquo; {{ __('pagination.previous') }}
                    </a>
                </li>
            @endif

            {{-- Links das páginas --}}
            @foreach ($elements as $element)
                {{-- Elipses --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Links numerados --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botão de próximo --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Próximo">
                        {{ __('pagination.next') }} &rsaquo;
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="Próximo">
                    <span class="page-link" aria-hidden="true">{{ __('pagination.next') }} &rsaquo;</span>
                </li>
            @endif
        </ul>
        <p class="text-center mt-3">
            {{ __('pagination.showing') }} {{ $paginator->firstItem() }} {{ __('pagination.to') }} {{ $paginator->lastItem() }} {{ __('pagination.of') }} {{ $paginator->total() }} {{ __('pagination.results') }}.
        </p>
    </nav>
@endif
