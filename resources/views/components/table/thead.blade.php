@if (count($headers) > 0)
    @php
        $sortAscGlyph = $this->flipSortIndicatorGlyphs ? '↓' : '↑';
        $sortDescGlyph = $this->flipSortIndicatorGlyphs ? '↑' : '↓';
    @endphp
    <thead class="table-ui__thead">
        <tr>
            @if ($this->showRowSelection)
                <th class="table-ui__th table-ui__th--select" scope="col">
                    {{-- The key makes the browser take over the state after rows were selected one by one. --}}
                    <input
                        type="checkbox"
                        class="table-ui__checkbox"
                        wire:key="table-ui-select-all-{{ $this->allDisplayedSelected ? 'on' : 'off' }}-{{ count($selectedRowKeys) }}"
                        wire:click="toggleSelectAll"
                        aria-label="{{ $this->allDisplayedSelected ? __('Deselect All') : ($bulkActionSelection === '' ? __('Select all') : __('Select rows')) }}"
                        @checked($this->allDisplayedSelected)
                    />
                </th>
            @endif
            @foreach ($headers as $index => $header)
                @php($columnKey = $columnKeys[$index] ?? (string) $index)
                <th
                    @class(['table-ui__th', 'table-ui__th--sorted' => $sortBy === $columnKey, 'table-ui__th--numeric' => $this->columnIsNumeric($index)])
                    scope="col"
                    wire:key="table-ui-h-{{ $index }}"
                    @if ($sortBy === $columnKey) aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : 'descending' }}" @endif
                >
                    <button type="button" wire:click="sort('{{ $columnKey }}')" class="table-ui__sort-button">
                        {{ $header }}
                        @if ($sortBy === $columnKey)
                            <span class="table-ui__sort-glyph" aria-hidden="true">{{ $sortDirection === 'asc' ? $sortAscGlyph : $sortDescGlyph }}</span>
                        @endif
                    </button>
                </th>
            @endforeach
            @foreach ($this->visibleRowActionSnapshots as $actionIndex => $actionSnap)
                <th
                    class="table-ui__th table-ui__th--action"
                    scope="col"
                    wire:key="table-ui-ha-{{ $actionIndex }}"
                    aria-hidden="true"
                ></th>
            @endforeach
        </tr>
    </thead>
@endif
