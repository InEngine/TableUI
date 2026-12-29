<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use InEngine\TableUI\Actions;
use InEngine\TableUI\ActionTypes\DeleteAction;
use InEngine\TableUI\Columns;
use InEngine\TableUI\ColumnTypes\Complex\MoneyColumn;
use InEngine\TableUI\ColumnTypes\Primitives\BooleanColumn;
use InEngine\TableUI\ColumnTypes\Primitives\StringColumn;
use InEngine\TableUI\Livewire\TableView;
use InEngine\TableUI\Options;
use InEngine\TableUI\Table;
use Livewire\Livewire;

function searchTable(?Options $options = null, ?Closure $delete = null): Table
{
    $rows = [['Ada Lovelace', 125000, true], ['Bob Stone', 5000, true], ['Cy <b>Ada</b>', 0, false]];
    $models = array_map(function (array $row, int $i): Model {
        $model = new class extends Model
        {
            protected $guarded = [];
        };

        return $model->forceFill(['id' => $i + 1, 'name' => $row[0], 'total' => $row[1], 'is_active' => $row[2]]);
    }, $rows, array_keys($rows));
    $table = new Table($models, new Columns([new StringColumn('name'), new MoneyColumn('total'), new BooleanColumn('is_active')]), $options);
    $table->setActions(new Actions([new DeleteAction(target: $delete ?? '/delete')]));

    return $table;
}

/** @return list<string> */
function foundNames(mixed $component): array
{
    return array_column($component->instance()->displayRows, 'name');
}

it('searches what the cells show', function (string $query, array $names): void {
    $component = Livewire::test(TableView::class, ['table' => searchTable()])->set('search', $query);
    expect(foundNames($component))->toBe($names);
})->with([
    ['ada', ['Ada Lovelace', 'Cy <b>Ada</b>']],
    ['ada love', ['Ada Lovelace']],
    ['$1,250', ['Ada Lovelace']],
    ['1250.00', ['Ada Lovelace']],
    ['125000', []],
    ['1', ['Ada Lovelace']],
]);

it('goes back to the first page, counts the matches and can be cleared', function (): void {
    Livewire::test(TableView::class, ['table' => searchTable(new Options(perPage: 1))])
        ->assertSee('1–1 of 3')
        ->set('paginationPage', 3)
        ->set('search', 'ada')
        ->assertSet('paginationPage', 1)
        ->assertSee('1–1 of 2')->assertSee('(from 3)')
        ->set('search', 'nobody')
        ->assertSee('Nothing matches “nobody”.')
        ->call('clearSearch')
        ->assertSet('search', '')->assertSee('1–1 of 3');
});

it('drops hidden rows from the selection, so that a bulk action cannot reach them', function (): void {
    app()->instance('deleted', $log = new ArrayObject);
    $component = Livewire::test(TableView::class, ['table' => searchTable(null, function (array $rows): void {
        app('deleted')->exchangeArray(array_column($rows, 'name'));
    })]);
    $component->call('toggleSelectAll')->set('search', 'bob');
    expect($component->get('selectedRowKeys'))->toHaveCount(1);

    $component->set('bulkActionSelection', 'delete')->call('executeBulkAction')->call('clearSearch');
    expect($log->getArrayCopy())->toBe(['Bob Stone'])
        ->and(foundNames($component))->toBe(['Ada Lovelace', 'Cy <b>Ada</b>']);
});

it('has no search box when it is switched off', function (): void {
    Livewire::test(TableView::class, ['table' => searchTable()])->assertSeeHtml('table-ui__search-input');
    Livewire::test(TableView::class, ['table' => searchTable(new Options(searchable: false))])->assertDontSeeHtml('table-ui__search-input');
    config()->set('tableui.search.enabled', false);
    Livewire::test(TableView::class, ['table' => searchTable()])->assertDontSeeHtml('table-ui__search-input');
    Livewire::test(TableView::class, ['table' => searchTable(), 'searchable' => true, 'searchPlaceholder' => 'Find a name'])->assertSeeHtml('placeholder="Find a name"');
});
