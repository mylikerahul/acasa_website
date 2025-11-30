<?php $link_limit = 3; ?>
@if ($paginator->lastPage() > 1)
    <div class="pagination-box text-center">
        <ul class="pagination justify-content-center align-items-center">

            {{-- Previous Page --}}
            <li class="page-item {{ ($paginator->currentPage() == 1) ? 'disabled' : '' }}">
                <a class="page-link d-flex align-items-center" href="{{ $paginator->url(1) }}"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="d-none d-md-inline">Previous</span></a>
            </li>
            {{-- Page Numbers --}}
            <?php
                $half_total_links = floor($link_limit / 2);
                $from = $paginator->currentPage() - $half_total_links;
                $to = $paginator->currentPage() + $half_total_links;

                if ($from < 1) {
                    $to += 1 - $from;
                    $from = 1;
                }

                if ($to > $paginator->lastPage()) {
                    $from -= $to - $paginator->lastPage();
                    $to = $paginator->lastPage();
                }

                $from = max($from, 1);
            ?>

            {{-- Show First Page and Ellipsis if needed --}}
            @if ($from > 1)
                <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                @if ($from > 2)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
            @endif

            {{-- Page Links --}}
            @for ($i = $from; $i <= $to; $i++)
                <li class="page-item {{ ($paginator->currentPage() == $i) ? 'active' : '' }}">
                    <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Show Ellipsis and Last Page if needed --}}
            @if ($to < $paginator->lastPage())
                @if ($to < $paginator->lastPage() - 1)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
                <li class="page-item"><a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a></li>
            @endif

            {{-- Next Page --}}
            <li class="page-item {{ ($paginator->currentPage() == $paginator->lastPage()) ? 'disabled' : '' }}">
                <a class="page-link d-flex align-items-center" href="{{ $paginator->url($paginator->currentPage() + 1) }}">
                    <span class="d-none d-md-inline">Next</span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            </li>
        </ul>
    </div>
@endif
