## inengine/tableui

Shows an Eloquent collection as an interactive Livewire table with search, filters, sorting, pages, and actions for one or many rows. It is a plain Laravel package and no Modulus module: it is on as soon as it is installed. The component needs `livewire/livewire` 4.

### What to call

- `InEngine\TableUI\Table::fromCollection($models, $columns, $options, $actions, $filters)`, then the Livewire component `tableui.table` with the property `table`. The name `tableui.table-view` in the README does not exist.
- `Columns`, `Options`, `Actions`, `Filters` are in `InEngine\TableUI`. Column types are in `ColumnTypes\Primitives` and `ColumnTypes\Complex`, actions in `ActionTypes`.
- Labels come from the key (`created_at` becomes "Created At") and are passed through `__()`.

### Always

- **Pass the columns.** Without them every attribute of the first model becomes a column.
- **Pass the actions**, or `Actions::empty()`. Otherwise the table adds view, edit and delete links to `/{Model}/{id}/...`, and delete sends a GET request to that address.
- **Limit the query.** All rows are sent to the browser and back with each request; pages, search and filters work on them in the component.
- **Check actions on the server.** The browser can change the rows. In a closure use only the id, load the record again and authorize.

### Actions

- Every action needs its own `name()`. With two of the same class, such as two `DeleteAction`, the first one always runs. Write a class that extends `ActionTypes\Action` for the second.
- `bulk: true` puts an action in the toolbar **and** in each row. The closure gets one row as an array from the row, and a list of rows from the toolbar.
- Closures are serialized: make them `static` and capture only simple values. Return an `ActionResponse` to say what happens to the rows.
- A text target may contain `{id}` and other keys of the row.

### Known limits

- Options of a column object are lost when cells are drawn: `new TimestampColumn('created_at', dateOnly: false)` still shows the date only. Use a plain `Column`, or a column class of your own.
- `MoneyColumn` divides by 100 (`tableui.column_types.money.divisor`).

### Config (`config/tableui.php`) and extension points

- `theme`, `search.enabled`, `pagination`, `page_sizes`, `action_id_key`, `empty_message`, `filters`, `column_types`.
- Register your own classes in `columns`, `renderers`, `actions` and `filter_definitions`. A renderer returns HTML that is not escaped again: use `e()`.
- Bind `InEngine\TableUI\Contracts\RemembersPageSize` to keep the number of rows per page with the account.
