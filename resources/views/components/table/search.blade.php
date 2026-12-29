{{-- Searches the visible columns (see {@see TableView::$search}). --}}
<div class="table-ui__search" role="search" wire:key="table-ui-search">
    <label for="{{ $bulkActionsSelectId }}-search" class="sr-only">{{ __('tableui::search.label') }}</label>
    <span class="table-ui__search-icon">{!! \InEngine\TableUI\Support\HeroiconOutlineSvg::inlineSvg('magnifying-glass', '') !!}</span>
    <input
        id="{{ $bulkActionsSelectId }}-search"
        type="search"
        class="table-ui__search-input"
        placeholder="{{ $searchPlaceholder }}"
        autocomplete="off"
        wire:model.live.debounce.250ms="search"
    />
    @if ($search !== '')
        <button type="button" class="table-ui__search-clear" wire:click="clearSearch" aria-label="{{ __('tableui::search.clear') }}">
            {!! \InEngine\TableUI\Support\HeroiconOutlineSvg::inlineSvg('x-mark', '') !!}
        </button>
    @endif
</div>
