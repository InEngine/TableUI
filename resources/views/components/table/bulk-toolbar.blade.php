{{-- Controls for the selected rows (nested inside {@see toolbar}). Select all is the checkbox in the header. --}}
<div class="table-ui__bulk-controls">
    @if ($this->hasBulkActionOptions)
        <div class="table-ui__bulk-actions">
            <label for="{{ $bulkActionsSelectId }}" class="sr-only">{{ __('Actions') }}</label>
            <select
                id="{{ $bulkActionsSelectId }}"
                wire:model.live="bulkActionSelection"
                class="table-ui__actions-select"
                @disabled($this->selectedRowKeys === [])
            >
                <option value="">{{ __('Actions') }}</option>
                @foreach ($this->bulkActionSnapshots as $snap)
                    <option value="{{ $snap['key'] }}">{{ $snap['label'] }}</option>
                @endforeach
            </select>
            @if (count($this->selectedRowKeys) > 1)
                @php($bulkSelectedCount = count($this->selectedRowKeys))
                @php($bulkSelectionLabel = __(':count selected', ['count' => $bulkSelectedCount]))
                @php($bulkSelectionSuffix = \Illuminate\Support\Str::substr($bulkSelectionLabel, \Illuminate\Support\Str::length((string) $bulkSelectedCount)))
                <span class="table-ui__bulk-selection-count" aria-live="polite">
                    <span class="table-ui__bulk-selection-count-number">{{ $bulkSelectedCount }}</span><span class="table-ui__bulk-selection-count-suffix">{{ $bulkSelectionSuffix }}</span>
                </span>
            @endif
        </div>
    @endif
    @if ($bulkActionSelection !== '')
        @php($activeBulk = collect($this->bulkActionSnapshots)->firstWhere('key', $bulkActionSelection) ?? collect($this->bulkActionSnapshots)->firstWhere('name', $bulkActionSelection))
        <button
            type="button"
            wire:click="executeBulkAction"
            class="{{ $this->actionButtonClasses($activeBulk['name'] ?? $bulkActionSelection) }}"
            @disabled($this->isBulkActionButtonDisabled)
        >
            {{ $activeBulk['label'] ?? $bulkActionSelection }}
        </button>
    @endif
    @if ($this->selectedRowKeys !== [])
        <button type="button" wire:click="clearBulkRowSelection" class="table-ui__deselect-all">
            {{ __('Deselect All') }}
        </button>
    @endif
</div>
