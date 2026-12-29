<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Table UI defaults
    |--------------------------------------------------------------------------
    |
    | Publish this file and adjust for your app. The Livewire table uses this when no
    | `emptyMessage` argument is passed; override per invocation via the component prop.
    |
    */
    'empty_message' => 'No rows to display.',

    /*
    |--------------------------------------------------------------------------
    | Action row identifier
    |--------------------------------------------------------------------------
    |
    | Row attribute used to target actions on the correct Eloquent model / database row:
    | Livewire selection keys ({@code {key}:{value}}), URL {@code {id}} token replacement, and closure payloads.
    |
    | • {@code id} — package default; use when the model primary key (often UUID) is present on each row payload.
    | • {@code hid} — human-readable id when routes and controllers resolve records by {@code hid} instead.
    |
    | Override per table via {@see \InEngine\TableUI\Options::setActionIdKey()} or the constructor argument.
    | {@see \InEngine\TableUI\Support\TableRowActionId} centralizes reads for app action handlers.
    |
    */
    'action_id_key' => 'id',

    /*
    |--------------------------------------------------------------------------
    | Delete method
    |--------------------------------------------------------------------------
    |
    | HTTP method for the address of a delete action. Use "GET" only for an app
    | that still deletes on a GET route: any link can set off such a route.
    |
    */

    'delete_method' => 'DELETE',

    /*
    |--------------------------------------------------------------------------
    | Row emphasis (optional)
    |--------------------------------------------------------------------------
    |
    | Per-table row styling is configured on {@see \InEngine\TableUI\Options::setRowEmphasis()} with a
    | closure that receives each row payload and returns {@see \InEngine\TableUI\Support\RowEmphasis::Bold},
    | {@see \InEngine\TableUI\Support\RowEmphasis::Highlight}, or {@code null}. There is no global default;
    | host apps supply criteria (for example unread contact messages → bold).
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Filters (combobox autocomplete)
    |--------------------------------------------------------------------------
    |
    | Typeable text-like filters (text, id-as-text, phone, email) use a combobox: type to narrow distinct
    | values, press Enter to add a substring needle, and toggle rows in the list (OR semantics). Enum
    | multiselect panels include a search field to narrow options. Date, datetime, time, number, and money
    | filters keep range or numeric controls. Date and datetime range inputs start blank (no
    | filter applied until the user sets from/to); HTML min/max on those inputs still reflect row data.
    |
    | Email filters treat "@domain.tld", ".tld", "domain.tld", and bare common TLD tokens (see package defaults)
    | specially so values like "com" match the domain suffix only (not substrings inside the local part).
    | Append ASCII punycode labels if needed via {@code email_extra_tld_labels}.
    |
    */
    'filters' => [
        'autocomplete_enabled' => true,
        'autocomplete_max_per_column' => 100,

        /*
        | When true, {@see \InEngine\TableUI\FilterTypes\FilterDefinition::forColumn()} builds enum column
        | filters as a multiselect dropdown (OR semantics: rows match any selected value; clear with ×).
        | When false, enum filters use a single {@code <select>}. Override per filter with
        | {@see \InEngine\TableUI\FilterTypes\FilterDefinition::$allowMultiple}.
        */
        'enum_allow_multiple' => true,

        /*
        | Enum filters with at most this many distinct options (from inferred table data or host-provided
        | labels) render as a single {@code <select>} (All + each option), like boolean / is_alumni filters.
        | Larger sets use {@see enum_allow_multiple} for multiselect vs single select.
        */
        'enum_single_select_max' => 2,

        /*
        | When true, {@see \InEngine\TableUI\FilterTypes\FilterDefinition::forColumn()} uses multiselect
        | controls for text, phone, and email column filters (distinct values from the current row payload,
        | OR semantics). When false, those filters use the single combobox or plain input. Override per
        | filter with {@see \InEngine\TableUI\FilterTypes\FilterDefinition::$allowMultiple}.
        */
        'text_like_allow_multiple' => true,

        /*
        | Extra registrar / ccTLD / gTLD labels merged into the built-in list used when an email filter
        | value is a single DNS label (no "@", no ".") — matching is against the host's last label only.
        */
        'email_extra_tld_labels' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme (Tailwind colors)
    |--------------------------------------------------------------------------
    |
    | Sets CSS variables on the root .table-ui wrapper pointing at your app’s Tailwind v4 palette:
    | --table-ui-primary and --table-ui-secondary each resolve to var(--color-{token}).
    |
    | Each value may be:
    | • A palette token: "gray-600", "rose-950"
    | • A custom / semantic name from your @theme: "primary", "secondary", "brand"
    | • Optional utility-style prefix (stripped): "text-gray-600", "bg-primary"
    |
    | • A CSS color: "#253d5b", "oklch(0.4 0.1 250)", "var(--brand)"
    |
    | The keys below that are commented out are optional. Without them the stylesheet picks a neutral look for light
    | and dark mode. A value set here applies to both modes; to set them apart, set the CSS variables instead, such as
    | `.dark { --table-ui-surface: #111 }`. Each key is a variable: control_radius is --table-ui-control-radius.
    | Tailwind only outputs theme colors your CSS uses; put a color used only here in `@theme static`.
    |
    */
    'theme' => [
        'primary' => 'gray-600',
        'secondary' => 'blue-600',
        // 'on_primary' => 'white',      Text on the primary color
        // 'danger' => 'red-600',        Delete buttons
        // 'surface' => 'white',         Background of the table
        // 'header' => 'gray-50',        Background of the header and filters
        // 'text' => 'gray-900',
        // 'muted' => 'gray-500',        Hints, counts and placeholders
        // 'border' => 'gray-200',
        // 'stripe' => 'gray-50',        Every other row
        // 'hover' => 'gray-100',        Row under the mouse
        // 'control' => 'white',         Background of inputs and buttons
        // 'radius' => '0.5rem',         Corners of the table
        // 'control_radius' => '0.375rem',
        // 'cell_x' => '0.75rem',        Space in the cells
        // 'cell_y' => '0.625rem',
        // 'font_size' => '0.875rem',
    ],

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    |
    | A search box above the table that looks through the text of all visible columns. Override per table with
    | {@see \InEngine\TableUI\Options::setSearchable()} or the Livewire mount argument {@code searchable}.
    |
    */
    'search' => [
        'enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Table scrollbars (overflow)
    |--------------------------------------------------------------------------
    |
    | Controls native overflow on the scroll wrapper around the <table> (toolbar stays outside).
    | Each axis accepts:
    | • "auto" — browser shows a scrollbar only when content overflows that axis (Tailwind overflow-*-auto).
    | • true or "true" — scrollbar track is always shown for that axis (overflow-*-scroll).
    | • false or "false" — overflow is clipped; no scrollbar on that axis (overflow-*-hidden).
    |
    | Override per {@see \InEngine\TableUI\Table} via {@see \InEngine\TableUI\Options}, or per Livewire mount
    | {@code scrollbarHorizontal} / {@code scrollbarVertical} / {@code verticalMaxHeight}.
    |
    | vertical_max_height — Optional CSS {@code max-height} on the scroll wrapper (toolbar stays outside).
    | Default {@code null}: height comes from layout — {@code .table-ui} / sheet / scroll use flex so the table
    | fills a bounded parent ({@code h-full}, {@code min-h-0}, flex column + {@code flex-1} on the Livewire root).
    | Set an explicit length (e.g. {@code min(70vh, 40rem)}) when you want a fixed cap instead of filling the host.
    |
    */
    'scrollbars' => [
        'horizontal' => 'auto',
        'vertical' => 'auto',
        'vertical_max_height' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination (client-side)
    |--------------------------------------------------------------------------
    |
    | Rows per page for the Livewire table body when the filtered result set is larger than this value.
    | The pager sits below the scroll area (bottom-right). Override per {@see \InEngine\TableUI\Options::setPerPage()}
    | / {@see \InEngine\TableUI\Livewire\TableView} mount argument {@code perPage}.
    |
    | • Integer {@code >= 1} — page size; navigation appears only when filtered rows {@code >} this number
    |   (sorting and filters both apply before counting).
    | • {@code 0} — disable pagination (show every row; no pager).
    |
    | {@see \InEngine\TableUI\Options} accepts {@code perPage: null} to use this config value, or any non-negative
    | integer (including numeric strings) to override for that table only.
    |
    */
    'pagination' => 25,

    /*
    | Rows per page the viewer can choose from below the table. The choice is remembered and used for every table:
    | for the session, or wherever your own {@see \InEngine\TableUI\Contracts\RemembersPageSize} binding keeps it.
    | An empty list hides the choice.
    */
    'page_sizes' => [10, 25, 50, 100],

    /*
    |--------------------------------------------------------------------------
    | Default client-side sort direction
    |--------------------------------------------------------------------------
    |
    | When {@see \InEngine\TableUI\Livewire\TableView} applies an initial sort (see {@see \InEngine\TableUI\Options::getEnableDefaultSort()}),
    | this value is used unless the host passes an explicit {@code defaultSortDirection} into {@see \InEngine\TableUI\Options}.
    |
    | • {@code asc} — package default: smallest / lowest key first when the default column is numeric ({@code id}, {@code hid}).
    | • {@code desc} — use when you want newest-first or largest-first on a monotonic column (override in {@see \InEngine\TableUI\Options} or published config).
    |
    | UUID {@code id} columns are not chronological in either direction; prefer {@see \InEngine\TableUI\Options::setEnableDefaultSort(false)}
    | or an explicit {@code defaultSortColumn} such as {@code created_at} when the row payload includes one.
    |
    */
    'default_sort_direction' => 'asc',

    /*
    |--------------------------------------------------------------------------
    | Link underline (email & phone columns)
    |--------------------------------------------------------------------------
    |
    | The Livewire table root adds exactly one of `.underlined` or `.no-underlined` on `.table-ui`.
    | When false (default), `.table-ui__link` anchors have no text underline; when true, underlines show.
    |
    */
    'underline_links' => false,

    /*
    |--------------------------------------------------------------------------
    | Column type defaults (presentation)
    |--------------------------------------------------------------------------
    |
    | Package-level options keyed by column kind. These values are merged with sensible
    | defaults in code; override only the branches you need.
    |
    | boolean — Used by {@see \InEngine\TableUI\ColumnTypes\Primitives\BooleanColumn} and
    | {@see \InEngine\TableUI\Rendering\BooleanColumnRenderer}.
    |
    | - `true` / `false`: each branch may define:
    |   - `icon` (string): Heroicons v2 **outline** icon slug (kebab-case), e.g. `check`, `x-mark`.
    |     Only built-in slugs ship in the package (`check`, `x-mark`, `chevron-down`, `funnel`, `question-mark-circle` as fallback);
    |     unknown slugs render the fallback icon until you extend {@see \InEngine\TableUI\Support\HeroiconOutlineSvg}.
    |   - `color` (string): Tailwind text colour applied to the SVG via `stroke="currentColor"`.
    |     You may pass:
    |       • a shorthand token such as `green-600` → normalized to `text-green-600`;
    |       • a full class list such as `text-green-600 dark:text-green-400`;
    |       • arbitrary-value / arbitrary-property Tailwind classes (`text-[#abc]`, `dark:text-white`);
    |       • any custom CSS class your application defines (e.g. `text-brand-accent`).
    |
    | - `show_false` (bool): when `false`, negative values render an empty cell (no false icon). Default `true`.
    |
    | Cell values are interpreted as boolean with common casts (bool, 0/1, "true"/"false", etc.).
    |
    | Column inference picks {@see \InEngine\TableUI\ColumnTypes\Primitives\BooleanColumn} when the attribute name
    | looks like a flag (`is_*`), or when `has_*` / `can_*` combine with a flag-like sample (bool or 0/1),
    | so numeric counts such as `has_children = 3` are not treated as booleans.
    |
    | money — {@see \InEngine\TableUI\ColumnTypes\Complex\MoneyColumn} (extends {@see \InEngine\TableUI\ColumnTypes\Primitives\NumberColumn}) / {@see \InEngine\TableUI\Rendering\MoneyColumnRenderer}.
    | Integer/decimal schema types with monetary names (e.g. `total`, `line_amount`) are inferred as money.
    | Stored values are divided by `divisor` (default 100 for cents → dollars display).
    |
    | Primitives under {@see \InEngine\TableUI\ColumnTypes\Primitives} map from {@see \Illuminate\Support\Facades\Schema::getColumnType()}:
    | StringColumn (varchar-family), TextColumn (text/medium/long/blob), EnumColumn, TimestampColumn (date/datetime/timestamp/time),
    | NumberColumn (non-ID numerics), IdColumn (uuid/guid and `id` / `*_id` / name contains uuid|ulid).
    |
    | Timestamp display formats ({@see \InEngine\TableUI\Support\TableUiTimestampFormats}):
    | • {@code date} schema columns → {@code column_types.date.format}
    | • {@code time} schema columns → {@code column_types.time.format}
    | • {@code datetime}, {@code datetimetz}, {@code timestamp} → {@code column_types.timestamp.datetime_format}
    | Published configs merge over these defaults per Laravel’s config merge (nested keys combine).
    |
    */
    'column_types' => [
        'text' => [
            'max_display_length' => 0,
        ],
        'timestamp' => [
            'datetime_format' => 'Y-m-d H:i:s',
        ],
        'number' => [
            'max_decimals' => 12,
        ],
        'id' => [
            // Trailing character count shown after "…" for ULID (UUID uses the last hyphen-separated segment).
            'ulid_suffix_length' => 8,
        ],
        'money' => [
            'divisor' => 100,
            'decimals' => 2,
            'prefix' => '$',
            'suffix' => '',
        ],
        /*
        | phone — Filter input for {@see \InEngine\TableUI\ColumnTypes\Complex\PhoneColumn}: NANP display when {@code default_country_code} is {@code 1}.
        */
        'phone' => [
            'default_country_code' => '1',
        ],
        /*
        | email — Filter input for {@see \InEngine\TableUI\ColumnTypes\Complex\EmailColumn}: inserts {@code .} before a bare TLD in {@code auto_dot_tlds} when the domain has no dot.
        */
        'email' => [
            'auto_dot_tlds' => ['com', 'org', 'net', 'edu', 'gov', 'io', 'co', 'uk', 'us', 'ca', 'de', 'fr'],
        ],
        'boolean' => [
            'show_false' => true,
            'true' => [
                'icon' => 'check',
                'color' => 'green-600',
            ],
            'false' => [
                'icon' => 'x-mark',
                'color' => 'red-600',
            ],
        ],
        /*
        | date — Used when the database column is {@code date} (not datetime); see {@see \InEngine\TableUI\ColumnTypes\Primitives\TimestampColumn::isDateOnly()}.
        */
        'date' => [
            'format' => 'Y-m-d',
        ],
        /*
        | time — Used when the database column is {@code time}; see {@see \InEngine\TableUI\ColumnTypes\Primitives\TimestampColumn::isTimeOnly()}.
        */
        'time' => [
            'format' => 'H:i:s',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Additional column type classes (FQCN)
    |--------------------------------------------------------------------------
    |
    | Each class must extend {@see \InEngine\TableUI\ColumnTypes\Column}, implement
    | {@see \InEngine\TableUI\Contracts\BuildsColumnFromAttributeKey} and
    | {@see \InEngine\TableUI\Contracts\DefinesColumnRenderers}, and declare at least one renderer
    | plus a default via {@see DefinesColumnRenderers::rendererClassNames()} and
    | {@see DefinesColumnRenderers::defaultRendererClassName()}. Every renderer FQCN listed there must
    | also appear under `renderers` below (unless it is a package built-in renderer).
    |
    | Registered types participate in {@see \InEngine\TableUI\Columns::fromAttributeKeys()} inference (with a
    | {@see \Illuminate\Support\Facades\Schema::getColumnType()} map from {@see \InEngine\TableUI\Table::columns()})
    | when applicable and in {@see \InEngine\TableUI\ColumnTypes\ColumnFactory::make()} via
    | {@see \InEngine\TableUI\Contracts\BuildsColumnFromAttributeKey::fromAttributeKey()}.
    |
    | @var list<class-string<\InEngine\TableUI\ColumnTypes\Column>>
    */
    'columns' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Additional renderer classes (FQCN)
    |--------------------------------------------------------------------------
    |
    | Each must extend {@see \InEngine\TableUI\Rendering\AbstractColumnRenderer}. Only renderers listed here
    | (or shipped with the package) may be instantiated for cells.
    |
    | @var list<class-string<\InEngine\TableUI\Rendering\AbstractColumnRenderer>>
    */
    'renderers' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Additional default action providers (FQCN)
    |--------------------------------------------------------------------------
    |
    | Each class must implement {@see \InEngine\TableUI\Contracts\BuildsDefaultTableAction}.
    | Providers are called by {@see \InEngine\TableUI\DefaultTableActions::forTable()} and may
    | return one extra {@see \InEngine\TableUI\ActionTypes\Action} (or null to skip).
    |
    | **In-place row sync (issue #9):** Mutating row/bulk actions (delete, update, closure targets)
    | refresh {@see \InEngine\TableUI\Livewire\TableView::$rows} via Livewire without a full page
    | reload. Closures may return {@see \InEngine\TableUI\ActionTypes\ActionResponse} to override
    | default removal/patch behaviour. String-target GET routes run in-process on the server; view/edit
    | links use Livewire {@code navigate: true}.
    |
    | @var list<class-string<\InEngine\TableUI\Contracts\BuildsDefaultTableAction>>
    */
    'actions' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Additional filter definition providers (FQCN)
    |--------------------------------------------------------------------------
    |
    | Each class must implement {@see \InEngine\TableUI\Contracts\BuildsFilterDefinitionForColumn}.
    | Providers are consulted by {@see \InEngine\TableUI\FilterTypes\FilterDefinition::forColumn()}
    | after built-in column mappings. Return null when a provider does not apply.
    |
    | @var list<class-string<\InEngine\TableUI\Contracts\BuildsFilterDefinitionForColumn>>
    */
    'filter_definitions' => [
        //
    ],

];
