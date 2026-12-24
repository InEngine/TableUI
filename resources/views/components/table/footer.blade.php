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
        @if ($this->pageSizeChoices !== [])
            <label class="table-ui__page-size">
                {{ __('tableui::pagination.rows_per_page') }}
                <select class="table-ui__page-size-select" wire:change="setPageSize($event.target.value)">
                    @foreach ($this->pageSizeChoices as $choice)
                        <option value="{{ $choice }}" @selected($choice === $paginationPerPage)>{{ $choice }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        @include('tableui::components.table.pagination')
    </div>
@endif
