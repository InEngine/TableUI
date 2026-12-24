{{-- Clears all filter inputs (see {@see TableView::clearAllFilters()}). Matches {@see filter-trigger.blade.php} layout (icon + label). --}}
<button
    type="button"
    class="table-ui__filter-trigger table-ui__filter-clear inline-flex items-center gap-2 px-3 py-2 text-sm font-medium transition-colors"
    wire:key="table-ui-filter-clear-all"
    wire:click="clearAllFilters"
    wire:loading.attr="disabled"
    @disabled($this->activeFilterCount === 0)
>
    {!! \InEngine\TableUI\Support\HeroiconOutlineSvg::inlineSvg('x-mark', '') !!}
    <span>{{ __('Clear Filters') }}</span>
</button>
