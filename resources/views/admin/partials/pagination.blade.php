@if($paginator->total())
<nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Pages">
    <p class="text-sm text-ink-soft">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries</p>
    @if($paginator->hasPages())
    @php $box = 'inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-bold'; $link = $box.' border-brand-line bg-white hover:border-brand-navy'; @endphp
    <ul class="flex flex-wrap gap-1">
        <li>@if($paginator->onFirstPage())<span class="{{ $box }} border-brand-line text-ink-soft" aria-disabled="true">Previous</span>@else<a class="{{ $link }}" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>@endif</li>
        @foreach($elements as $element)
            @if(is_string($element))
                <li><span class="{{ $box }} border-transparent">{{ $element }}</span></li>
            @else
                @foreach($element as $page => $url)
                    <li>@if($page === $paginator->currentPage())<span class="{{ $box }} border-brand-red bg-brand-red text-white" aria-current="page">{{ $page }}</span>@else<a class="{{ $link }}" href="{{ $url }}">{{ $page }}</a>@endif</li>
                @endforeach
            @endif
        @endforeach
        <li>@if($paginator->hasMorePages())<a class="{{ $link }}" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>@else<span class="{{ $box }} border-brand-line text-ink-soft" aria-disabled="true">Next</span>@endif</li>
    </ul>
    @endif
</nav>
@endif
