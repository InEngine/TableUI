<?php

use InEngine\TableUI\Contracts\RemembersPageSize;
use InEngine\TableUI\Livewire\TableView;
use InEngine\TableUI\Options;
use InEngine\TableUI\Table;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

function pagedTable(int $rows, ?Options $options = null, mixed $perPage = null): Testable
{
    return Livewire::test(TableView::class, [
        'table' => new Table([], null, $options ?? new Options),
        'headers' => ['Name'],
        'rows' => array_map(static fn (int $i): array => [sprintf('User-%03d', $i)], range(1, $rows)),
        'perPage' => $perPage,
    ]);
}

it('starts with 25 rows', function (): void {
    expect((require __DIR__.'/../../config/tableui.php')['pagination'])->toBe(25);
    pagedTable(60)->assertSet('paginationPerPage', 25);
});

it('changes the page size, stays at the same rows and remembers it for other tables', function (): void {
    pagedTable(60, new Options(perPage: 10))
        ->call('gotoPaginationPage', 4)->assertSee('User-031')
        ->call('setPageSize', '25')->assertSet('paginationPerPage', 25)->assertSet('paginationPage', 2)->assertSee('User-031');

    pagedTable(60)->assertSet('paginationPerPage', 25);
    pagedTable(60, new Options(perPage: 10))->assertSet('paginationPerPage', 25);
});

it('takes only the offered sizes', function (): void {
    pagedTable(60)->call('setPageSize', 100000)->assertSet('paginationPerPage', 25)->call('setPageSize', 0)->assertSet('paginationPerPage', 25);
});

it('leaves tables without pages alone', function (): void {
    app(RemembersPageSize::class)->put(10);

    pagedTable(60, perPage: 0)->assertSet('paginationPerPage', 0)->assertDontSeeHtml('table-ui__page-size')->call('setPageSize', 25)->assertSet('paginationPerPage', 0);
});

it('offers no choice to small tables, or when it is turned off', function (): void {
    pagedTable(10)->assertDontSeeHtml('table-ui__page-size');
    pagedTable(11)->assertSeeHtml('table-ui__page-size');
    config(['tableui.page_sizes' => []]);
    pagedTable(60)->assertDontSeeHtml('table-ui__page-size');
});

it('jumps to the last page of many', function (): void {
    pagedTable(300, new Options(perPage: 10))->assertSeeHtml('table-ui__pagination-nav--last')->call('gotoPaginationPage', 30)->assertSee('User-300');
    pagedTable(30, new Options(perPage: 10))->assertDontSeeHtml('table-ui__pagination-nav--last');
});

it('names every cell for the card view', function (): void {
    pagedTable(3)->assertSeeHtml('data-label="Name"')->assertSeeHtml('table-ui__sheet--fit-s');
});
