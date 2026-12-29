<?php

namespace InEngine\TableUI\Livewire\Concerns;

use InEngine\TableUI\ColumnTypes\Column;
use InEngine\TableUI\ColumnTypes\Complex\MoneyColumn;
use InEngine\TableUI\ColumnTypes\Complex\PhoneColumn;
use InEngine\TableUI\ColumnTypes\Primitives\BooleanColumn;
use InEngine\TableUI\ColumnTypes\Primitives\NumberColumn;
use InEngine\TableUI\ColumnTypes\Primitives\TimestampColumn;
use InEngine\TableUI\Livewire\TableView;
use InEngine\TableUI\Support\TableUiSearch;

/**
 * Search box of {@see TableView}. It looks through the visible columns and works together with the filters.
 */
trait SearchesRows
{
    public string $search = '';

    public bool $searchable = true;

    public string $searchPlaceholder = '';

    /**
     * Search text per row index, built once per request and data revision.
     *
     * @var array<int, array{text: string, phones: list<string>}>
     */
    private array $searchIndex = [];

    private int $searchIndexRevision = -1;

    public function updatedSearch(): void
    {
        $this->paginationPage = 1;
        $this->forgetHiddenSelection();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->paginationPage = 1;
    }

    public function getIsSearchingProperty(): bool
    {
        return $this->searchable && trim($this->search) !== '';
    }

    /**
     * @param  list<array<array-key, mixed>>  $rows
     * @return array<int, array<array-key, mixed>> Keeps the indexes of the rows
     */
    protected function applySearchToRows(array $rows): array
    {
        if (! $this->searchable || trim($this->search) === '') {
            return $rows;
        }

        return array_filter($rows, function (array $row, int $index): bool {
            $entry = $this->searchEntry($index, $row);

            return TableUiSearch::matches($this->search, $entry['text'], $entry['phones']);
        }, ARRAY_FILTER_USE_BOTH);
    }

    /**
     * Unselects rows that a search or filter hides, so that a bulk action only touches rows the user can find in the table.
     */
    protected function forgetHiddenSelection(): void
    {
        if ($this->selectedRowKeys === []) {
            return;
        }

        $this->selectedRowKeys = array_values(array_intersect($this->selectedRowKeys, $this->keysForFilteredRows()));
        $this->updatedSelectedRowKeys($this->selectedRowKeys);
    }

    /**
     * @param  array<array-key, mixed>  $row
     * @return array{text: string, phones: list<string>}
     */
    private function searchEntry(int $index, array $row): array
    {
        if ($this->searchIndexRevision !== $this->tableDataRevision) {
            $this->searchIndex = [];
            $this->searchIndexRevision = $this->tableDataRevision;
        }

        return $this->searchIndex[$index] ??= $this->buildSearchEntry($row);
    }

    /**
     * @param  array<array-key, mixed>  $row
     * @return array{text: string, phones: list<string>}
     */
    private function buildSearchEntry(array $row): array
    {
        $texts = [];
        $phones = [];

        foreach ($this->columnKeys as $index => $key) {
            $class = $this->columnTypeClasses[$index] ?? Column::class;
            if (is_a($class, BooleanColumn::class, true)) {
                continue;
            }

            // What the cell shows, such as "$1,250.00" for 125000.
            $shown = html_entity_decode(strip_tags($this->renderCellForRow($row, $index)), ENT_QUOTES | ENT_HTML5);
            $texts[] = $shown;
            $value = data_get($row, $key);

            if (is_a($class, MoneyColumn::class, true) || is_a($class, NumberColumn::class, true)) {
                $texts[] = str_replace(',', '', $shown);
            } elseif (is_string($value) && $value !== $shown && ! is_a($class, TimestampColumn::class, true)) {
                // Cells may show a shortened value.
                $texts[] = $value;
            }

            if (is_a($class, PhoneColumn::class, true) && is_scalar($value)) {
                $phones[] = TableUiSearch::digits((string) $value);
            }
        }

        return ['text' => implode("\n", array_map(TableUiSearch::normalize(...), $texts)), 'phones' => $phones];
    }
}
