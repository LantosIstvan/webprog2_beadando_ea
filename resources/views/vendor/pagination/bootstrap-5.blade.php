<nav class="d-flex justify-items-center justify-content-between">
    <div class="d-flex justify-content-between flex-fill d-sm-none">
        @if ($paginator->hasPages())
            <ul class="pagination">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">@lang('pagination.previous')</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">@lang('pagination.previous')</a>
                    </li>
                @endif

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">@lang('pagination.next')</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">@lang('pagination.next')</span>
                    </li>
                @endif
            </ul>
        @endif
    </div>

    {{-- <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between"> --}}
    <div class="d-none flex-sm-fill d-sm-flex align-items-center justify-content-between">
        <div>
            {{-- <p class="small text-muted">
                {!! __('Showing') !!}
                <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
                {!! __('to') !!}
                <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
                {!! __('of') !!}
                <span class="fw-semibold">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            </p> --}}
            <p class="small text-muted mb-0">
                Összesen: <span class="fw-semibold">{{ $paginator->total() }}</span> elem
                @if($paginator->total() > 0)
                    • Mutatva: <span class="fw-semibold">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                @endif
            </p>
        </div>

        {{-- Pagination middleware oldalválasztó --}}
        {{-- csak akkor mutasd, ha a middleware beállította a per_page attribútumot --}}
        @if (request()->attributes->has('per_page'))
            <div>
                <form method="GET" class="d-flex gap-2 align-items-center">
                    {{-- Megőrizzük a többi query paramétert (kiv. per_page és page) --}}
                    @foreach(request()->except(['per_page', 'page', '_token']) as $key => $val)
                        @if(is_array($val))
                            @foreach($val as $subVal)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $subVal }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <input type="hidden" name="page" value="1">

                    @php
                        $allowed = config('pagination.allowed', [25, 50, 100]);
                        $currentPerPage = (int) $paginator->perPage();
                    @endphp

                    <label for="per_page" class="form-label m-0 me-1 small text-muted">Oldalméret:</label>
                    <select id="per_page" name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($allowed as $opt)
                            <option value="{{ $opt }}" @selected($currentPerPage === (int) $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        @endif

        @if ($paginator->hasPages())
            <div>
                <ul class="pagination">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
</nav>
