@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <p class="pagination-summary">
            Résultats {{ $paginator->firstItem() }} à {{ $paginator->lastItem() }} sur {{ $paginator->total() }}
        </p>
        <ul class="pagination-list">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagination-link is-disabled" aria-disabled="true"><i data-lucide="chevron-left" aria-hidden="true"></i> Précédent</span>
                @else
                    <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i data-lucide="chevron-left" aria-hidden="true"></i> Précédent</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagination-link is-gap" aria-hidden="true">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pagination-link is-current" aria-current="page"><span class="sr-only">Page </span>{{ $page }}</span>
                            @else
                                <a class="pagination-link" href="{{ $url }}"><span class="sr-only">Page </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant <i data-lucide="chevron-right" aria-hidden="true"></i></a>
                @else
                    <span class="pagination-link is-disabled" aria-disabled="true">Suivant <i data-lucide="chevron-right" aria-hidden="true"></i></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
