---
name: inengine-tableui
description: "Use when building or changing a table with inengine/tableui: choosing columns, options and filters, adding row or bulk actions, theming it, writing a custom column with renderer, or finding out why an action or date behaves oddly."
---

# Tables

## A table

```php
use InEngine\TableUI\Actions;
use InEngine\TableUI\ActionTypes\RowLinkAction;
use InEngine\TableUI\ActionTypes\ViewAction;
use InEngine\TableUI\Columns;
use InEngine\TableUI\ColumnTypes\Complex\EmailColumn;
use InEngine\TableUI\ColumnTypes\Primitives\TextColumn;
use InEngine\TableUI\Options;
use InEngine\TableUI\Table;

$table = Table::fromCollection(
    Student::query()->select(['id', 'last_name', 'email'])->orderBy('last_name')->limit(500)->get(),
    new Columns([new TextColumn('last_name'), new EmailColumn('email')]),
    new Options(defaultSortColumn: 'last_name', searchPlaceholder: 'Search students'),
    new Actions([
        new RowLinkAction(target: '/students/{id}'),
        new ViewAction('Open', '/students/{id}'),
    ]),
);
```

```blade
<livewire:tableui.table :table="$table" empty-message="No students yet." />
```

Only the columns, the model key and the action id are sent to the browser. A value that is not a column cannot be used in a closure, in `rowEmphasis` or in a link. The table is built once: it does not follow later changes of `$table`. Give the tag a new `wire:key` to build it again.

To keep the order of the query use `new Options(enableDefaultSort: false)`.

## An action for one or many rows

```php
use Illuminate\Support\Facades\Gate;
use InEngine\TableUI\ActionTypes\ActionResponse;
use InEngine\TableUI\ActionTypes\DeleteAction;

new DeleteAction('Delete', static function (array $data): ActionResponse {
    $rows = array_is_list($data) ? $data : [$data];   // toolbar: many rows, row button: one
    $students = Student::query()->findMany(array_column($rows, 'id'));

    foreach ($students as $student) {
        Gate::authorize('delete', $student);
    }
    $students->each->delete();

    return ActionResponse::removeRowsForRows($rows);
}, bulk: true),
```

- After a change of values return `ActionResponse::patchRowsForRows($rows, ['status' => 'done'])`, otherwise `ActionResponse::none()`.
- `DeleteAction` is a bulk action by default; the other classes are not.
- There is no question before deleting. Use an own page or component when one is needed.

For a second action of the same kind write a class with its own name:

```php
use InEngine\TableUI\ActionTypes\Action;

final class ArchiveAction extends Action
{
    public function name(): string
    {
        return 'archive';
    }
}
```

## Own column

Extend `ColumnTypes\Column`, override `rendererClassNames()` and `defaultRendererClassName()`, and write a renderer that extends `Rendering\AbstractColumnRenderer`:

```php
public function renderCell(Column $column, mixed $value): string
{
    return '<strong>'.e((string) $value).'</strong>';
}
```

List both classes in `tableui.columns` and `tableui.renderers`. A column that is not listed is shown as plain text. Do not add constructor options: cells are drawn from the key and class only. The README has the full example with `SkuColumn`.

## Look

Import `resources/css/tableui.css` of the package after Tailwind, set `tableui.theme`, and overrule single values with `--table-ui-*` in CSS. Publish the views (`tableui-views`) only when the structure must change.
