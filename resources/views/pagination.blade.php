<div class="pagination_content">
    @if ($data->lastPage() > 1)
        <div class="pagination_enteries">
            Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries
        </div>
        <ul class="pagination">
            @php
                $maxPages = 5; // Maximum number of pages to show
                $halfMaxPages = floor($maxPages / 2);
                $currentPage = $data->currentPage();
                $lastPage = $data->lastPage();
                $startPage = max($currentPage - $halfMaxPages, 1);
                $endPage = min($startPage + $maxPages - 1, $lastPage);
            @endphp

            @for ($i = $startPage; $i <= $endPage; $i++)
                <li class="paginate_button_custom {{ $i == $currentPage ? 'current' : '' }}">
                    <a href="{{ $data->url($i) }}" data-page="{{$i}}">{{ $i }}</a>
                </li>
            @endfor

            @if ($endPage < $lastPage)
                <li>
                    <span>&hellip;</span>
                </li>
                <li class="paginate_button_custom">
                    <a href="{{ $data->url($lastPage) }}"  data-page="{{$lastPage}}">{{ $lastPage }}</a>
                </li>
            @endif
        </ul>
    @endif
</div>
