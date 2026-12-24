{{-- Row count and pager. --}}
@if ($this->matchingRowCount > 0)
    <div class="table-ui__footer">
        <p class="table-ui__row-count" role="status">
            @if ($this->paginationShouldShow)
                {{ __('tableui::search.showing_range', [...$this->displayedRange, 'total' => $this->matchingRowCount]) }}
            @else
                {{ trans_choice('tableui::search.showing_all', $this->matchingRowCount) }}
            @endif
            @if ($this->matchingRowCount < count($rows))
                {{ __('tableui::search.filtered_from', ['count' => count($rows)]) }}
            @endif
        </p>
        @include('tableui::components.table.pagination')
    </div>
@endif
