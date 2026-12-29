<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use InEngine\TableUI\Actions;
use InEngine\TableUI\ActionTypes\ActionResponse;
use InEngine\TableUI\ActionTypes\DeleteAction;
use InEngine\TableUI\ActionTypes\UpdateAction;
use InEngine\TableUI\Columns;
use InEngine\TableUI\ColumnTypes\Column;
use InEngine\TableUI\ColumnTypes\ColumnFactory;
use InEngine\TableUI\ColumnTypes\Primitives\TimestampColumn;
use InEngine\TableUI\Livewire\TableView;
use InEngine\TableUI\Table;
use Livewire\Exceptions\MethodNotFoundException;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

class TableActionSafetyModel extends Model
{
    protected $guarded = [];

    public $timestamps = false;
}

class SuffixColumn extends Column
{
    public function __construct(string $attributeKey, public readonly string $suffix = '')
    {
        parent::__construct($attributeKey);
    }

    public function options(): array
    {
        return ['suffix' => $this->suffix];
    }
}

function safetyTable(Actions $actions, ?Columns $columns = null): Testable
{
    $models = array_map(static fn (int $id): Model => (new TableActionSafetyModel)->forceFill(['id' => $id, 'name' => 'Row '.$id, 'at' => '2026-05-04 13:45:00']), [1, 2, 3]);
    $table = new Table($models, $columns ?? new Columns([new Column('name')]));
    $table->setActions($actions);

    return Livewire::test(TableView::class, ['table' => $table]);
}

beforeEach(fn () => $GLOBALS['tableui_ran'] = []);
afterEach(function () {
    unset($GLOBALS['tableui_ran']);
});

function deletesNamed(): Actions
{
    return new Actions([
        new DeleteAction('Delete', static function (array $row): ActionResponse {
            $GLOBALS['tableui_ran'][] = ['row', $row['id'] ?? null];

            return ActionResponse::removeRowsForRows([$row]);
        }, bulk: false),
        new DeleteAction('Delete selected', static function (array $rows): ActionResponse {
            $GLOBALS['tableui_ran'][] = ['bulk', array_column($rows, 'id')];

            return ActionResponse::removeRowsForRows($rows);
        }, bulk: true),
    ]);
}

it('does not let the browser change what the server decided', function (string $property, mixed $value) {
    safetyTable(Actions::empty())->set($property, $value);
})->with([
    'the id of a row' => ['rows.0.id', 99],
    'all rows' => ['rows', [['id' => 99, 'name' => 'Forged']]],
    'the closure of an action' => ['actionSnapshots', [['key' => 'x', 'name' => 'x', 'serializedClosure' => 'Zm9yZ2Vk']]],
    'the closure for the emphasis' => ['serializedRowEmphasisClosure', 'Zm9yZ2Vk'],
    'the columns' => ['columnKeys', ['secret']],
    'the column classes' => ['columnTypeClasses', [stdClass::class]],
    'the column options' => ['columnOptions', [['suffix' => 'x']]],
    'the key for actions' => ['actionIdKey', 'name'],
    'the filters' => ['filterDefinitions', []],
])->throws(CannotUpdateLockedPropertyException::class);

it('does not offer the browser methods that change rows', function (string $method) {
    safetyTable(Actions::empty())->call($method, ['id:1' => ['id' => 99]]);
})->with(['patchRowsByKeys', 'removeRowsByKeys', 'bulkSnapshotFor'])->throws(MethodNotFoundException::class);

it('runs the chosen one of two actions with the same name', function () {
    $table = safetyTable(deletesNamed());
    expect(array_column($table->get('actionSnapshots'), 'key'))->toBe(['delete', 'delete#2']);

    $table->call('runRowAction', 'delete', 'id:1');
    $table->set('selectedRowKeys', ['id:2', 'id:3'])->set('bulkActionSelection', 'delete#2')->call('executeBulkAction');

    expect($GLOBALS['tableui_ran'])->toBe([['row', 1], ['bulk', [2, 3]]]);
    $table->assertCount('rows', 0);
});

it('takes the bulk action when only a name is given for the selected rows', function () {
    safetyTable(deletesNamed())->set('selectedRowKeys', ['id:2'])->set('bulkActionSelection', 'delete')->call('executeBulkAction');

    expect($GLOBALS['tableui_ran'])->toBe([['bulk', [2]]]);
});

it('never runs an action for selected rows that is only meant for one', function () {
    safetyTable(new Actions([
        new UpdateAction('Touch', static function (): void {
            $GLOBALS['tableui_ran'][] = 'touched';
        }),
    ]))->set('selectedRowKeys', ['id:2'])->set('bulkActionSelection', 'update')->call('executeBulkAction');

    expect($GLOBALS['tableui_ran'])->toBe([]);
});

it('gives the closure of a bulk action a list, also from the button in a row', function () {
    safetyTable(deletesNamed())->assertSee('Delete selected')->call('runRowAction', 'delete#2', 'id:3')->assertCount('rows', 2);

    expect($GLOBALS['tableui_ran'])->toBe([['bulk', [3]]]);
});

it('deletes with DELETE unless the app asks for GET', function (?string $configured, string $expected) {
    if ($configured !== null) {
        config(['tableui.delete_method' => $configured]);
    }
    Route::any('/gone/{id}', function (string $id) {
        $GLOBALS['tableui_ran'][] = [request()->method(), $id];
    });

    safetyTable(new Actions([new DeleteAction(target: '/gone/{id}', bulk: false)]))->call('runRowAction', 'delete', 'id:2')->assertCount('rows', 2);

    expect($GLOBALS['tableui_ran'])->toBe([[$expected, '2']]);
})->with([[null, 'DELETE'], ['get', 'GET']]);

it('keeps the options of a column when it draws the cells', function () {
    safetyTable(Actions::empty(), new Columns([new TimestampColumn('at', dateOnly: false)]))->assertSee('2026-05-04 13:45:00');
    safetyTable(Actions::empty(), new Columns([new TimestampColumn('at', dateOnly: false, timeOnly: true)]))->assertSee('13:45:00')->assertDontSee('2026-05-04');
    safetyTable(Actions::empty(), new Columns([new TimestampColumn('at')]))->assertSee('2026-05-04')->assertDontSee('13:45:00');

    config(['tableui.columns' => [SuffixColumn::class]]);
    expect(ColumnFactory::make('name', SuffixColumn::class, null, (new SuffixColumn('name', '!'))->options())->suffix)->toBe('!');
});
