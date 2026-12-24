{{--
    Text / phone / email filter: type a substring needle (Enter to add) plus a multiselect list of distinct
    values from the current row payload (OR semantics via {@see TableView::$filterValues} list<string>).

    @var string $wireModelPath  Livewire path, e.g. filterValues.user_name
    @var string $fieldId
    @var string|null $ariaLabelledby
    @var iterable<mixed, mixed> $acOpts  Distinct suggestion strings from the column
    @var string $inputType  search|tel|email
    @var string|null $inputmode
--}}
@props([
    'wireModelPath',
    'fieldId',
    'ariaLabelledby' => null,
    'acOpts' => [],
    'inputType' => 'search',
    'inputmode' => null,
])
@php
    $distinctOpts = [];
    foreach ($acOpts as $_v) {
        $distinctOpts[(string) $_v] = (string) $_v;
    }
@endphp
@php($listboxId = $fieldId.'-listbox')
@php($inputId = $fieldId.'-needle')
<div
    class="table-ui__filter-typeahead-multi table-ui__filter-enum-multi relative min-w-0 w-full max-w-full overflow-hidden"
    x-data="{
        wireModelPath: @js($wireModelPath),
        labels: @js($distinctOpts),
        selected: @entangle($wireModelPath).live,
        draft: '',
        open: false,
        panelStyle: {},
        positionPanel() {
            const el = this.$refs.anchor;
            if (!el || typeof el.getBoundingClientRect !== 'function') {
                return;
            }
            const r = el.getBoundingClientRect();
            const gap = 4;
            const spaceBelow = window.innerHeight - r.bottom - gap - 8;
            const maxH = Math.min(208, Math.max(96, spaceBelow));
            this.panelStyle = {
                position: 'fixed',
                left: Math.min(Math.max(8, r.left), window.innerWidth - r.width - 8) + 'px',
                top: r.bottom + gap + 'px',
                width: r.width + 'px',
                maxHeight: maxH + 'px',
                zIndex: 500,
            };
        },
        bindScrollReposition() {
            if (this._scrollBound) {
                return;
            }
            this._onScrollReposition = () => {
                if (this.open) {
                    this.positionPanel();
                }
            };
            const scrollEl = this.$refs.anchor?.closest('.table-ui__scroll');
            if (scrollEl) {
                scrollEl.addEventListener('scroll', this._onScrollReposition, { passive: true });
            }
            window.addEventListener('resize', this._onScrollReposition);
            document.addEventListener('scroll', this._onScrollReposition, true);
            this._scrollBound = true;
        },
        labelFor(value) {
            const v = String(value);
            return this.labels[v] ?? this.labels[value] ?? v;
        },
        get hasSelection() {
            return Array.isArray(this.selected) && this.selected.length > 0;
        },
        get selectedChips() {
            return Array.isArray(this.selected) ? this.selected : [];
        },
        syncDraftToWire() {
            if (this.hasSelection) {
                return;
            }
            this.$wire.set(this.wireModelPath, (this.draft ?? '').toString().trim());
        },
        get optionKeys() {
            return Object.keys(this.labels ?? {});
        },
        get filteredOptionKeys() {
            const q = (this.draft ?? '').toString().toLowerCase().trim();
            const keys = this.optionKeys;
            if (!keys.length) {
                return [];
            }
            if (!q) {
                return keys.slice(0, 80);
            }
            return keys.filter((k) => {
                const label = String(this.labels[k] ?? k).toLowerCase();
                return label.includes(q) || String(k).toLowerCase().includes(q);
            });
        },
        commitDraft() {
            const t = (this.draft ?? '').toString().trim();
            if (t === '') {
                return;
            }
            let s = Array.isArray(this.selected) ? [...this.selected] : [];
            if (!s.some((x) => String(x) === t)) {
                s.push(t);
            }
            this.selected = s;
            this.draft = '';
        },
        toggle(rawVal) {
            const val = String(rawVal);
            let s = Array.isArray(this.selected) ? [...this.selected] : [];
            const i = s.findIndex((x) => String(x) === val);
            if (i === -1) {
                s.push(val);
            } else {
                s.splice(i, 1);
            }
            this.selected = s;
        },
        remove(rawVal) {
            const val = String(rawVal);
            if (!Array.isArray(this.selected)) {
                return;
            }
            this.selected = this.selected.filter((x) => String(x) !== val);
        },
        isOn(val) {
            const v = String(val);
            if (!Array.isArray(this.selected)) {
                return false;
            }
            return this.selected.some((x) => String(x) === v);
        },
        init() {
            if (typeof this.selected === 'string' && this.selected.trim() !== '') {
                this.draft = this.selected;
            }
            this.$watch('draft', () => this.syncDraftToWire());
            this.$watch('open', (isOpen) => {
                if (isOpen) {
                    this.bindScrollReposition();
                    this.$nextTick(() => this.positionPanel());
                }
            });
        },
    }"
    @click.outside="open = false"
>
    <div class="table-ui__filter-typeahead-multi__stack flex w-full min-w-0 max-w-full flex-col gap-[0.5em]">
        <div class="table-ui__filter-enum-multi-control w-full min-w-0 max-w-full overflow-hidden" x-ref="anchor">
            <input
                id="{{ $inputId }}"
                type="{{ $inputType }}"
                @if ($inputmode !== null && $inputmode !== '') inputmode="{{ $inputmode }}" @endif
                class="table-ui__filter-input w-full min-w-0 px-2 py-1.5 text-sm"
                x-model="draft"
                @focus="open = true"
                @input="open = true"
                @keydown.enter.prevent="commitDraft(); open = filteredOptionKeys.length > 0"
                @keydown.escape.stop="open = false"
                placeholder="{{ __('Filter') }}"
                title="{{ __('Type to filter, Enter to add') }}"
                autocomplete="off"
                role="combobox"
                aria-autocomplete="list"
                aria-controls="{{ $listboxId }}"
                :aria-expanded="open && filteredOptionKeys.length > 0"
                @if ($ariaLabelledby !== null) aria-labelledby="{{ $ariaLabelledby }}" @endif
            />
        </div>

        <div
            class="table-ui__filter-typeahead-multi-chips"
            x-show="hasSelection"
            x-cloak
            role="group"
            aria-label="{{ __('Applied filters') }}"
        >
            <template x-for="tag in selectedChips" :key="String(tag)">
                <button
                    type="button"
                    class="table-ui__filter-typeahead-multi-chip px-2 py-0.5 text-left text-xs font-medium"
                    @click.stop="remove(tag)"
                >
                    <span class="table-ui__filter-typeahead-multi-chip-label" x-text="labelFor(tag)"></span>
                    <span class="shrink-0" aria-hidden="true">×</span>
                    <span class="sr-only">{{ __('Remove') }}</span>
                </button>
            </template>
        </div>
    </div>

    <ul
        x-cloak
        x-show="open && filteredOptionKeys.length > 0"
        x-transition.opacity.duration.150ms
        id="{{ $listboxId }}"
        class="table-ui__filter-enum-multi-panel table-ui__filter-dropdown-panel fixed overflow-y-auto py-1 text-left text-sm"
        :style="panelStyle"
        role="listbox"
        aria-multiselectable="true"
        aria-label="{{ __('Distinct values') }}"
    >
        <template x-for="value in filteredOptionKeys" :key="String(value)">
            <li role="presentation">
                <button
                    type="button"
                    class="table-ui__filter-enum-multi-option w-full px-3 py-2 text-left text-sm transition-colors"
                    role="option"
                    :class="{ 'table-ui__filter-enum-multi-option--selected': isOn(value) }"
                    :aria-selected="isOn(value)"
                    @mousedown.prevent.stop="toggle(value)"
                >
                    <span class="block truncate" x-text="labelFor(value)"></span>
                </button>
            </li>
        </template>
    </ul>
</div>
