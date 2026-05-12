@extends('layouts.app')

@php
    $formProduct = $editProduct ?? null;
    $sqlHeaders = $sqlConsole['headers'] ?? [];
    $sqlRows = $sqlConsole['rows'] ?? [];
@endphp

@section('content')
    <section class="hero hero-admin">
        <div>
            <p class="eyebrow">Northwind Control Center</p>
            <h1>Welcome Page, Reworked as a Database Admin Interface</h1>
            <p>
                This landing page now behaves like a compact phpMyAdmin-style workspace for the Northwind demo:
                an application tab for CRUD, a database inspector, a safer read-only SQL console, and a tutorial area.
            </p>
        </div>
        <div class="hero-side">
            <div class="note">
                Security note: the SQL console intentionally allows read-only statements only. It is much safer than exposing arbitrary
                write access from a browser session.
            </div>
        </div>
    </section>

    <section class="tab-strip">
        <a href="{{ route('northwind.index', ['tab' => 'application']) }}" class="tab-chip {{ $activeTab === 'application' ? 'is-active' : '' }}">Application</a>
        <a href="{{ route('northwind.index', ['tab' => 'database']) }}" class="tab-chip {{ $activeTab === 'database' ? 'is-active' : '' }}">Database</a>
        <a href="{{ route('northwind.index', ['tab' => 'cmd']) }}" class="tab-chip {{ $activeTab === 'cmd' ? 'is-active' : '' }}">CMD</a>
        <a href="{{ route('northwind.index', ['tab' => 'guideline']) }}" class="tab-chip {{ $activeTab === 'guideline' ? 'is-active' : '' }}">Guideline</a>
    </section>

    @if (session('status'))
        <div class="flash flash-success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash flash-error">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($activeTab === 'application')
        <section class="grid stats">
            <article class="stat">
                <span class="muted">Products</span>
                <strong>{{ $summary['products'] }}</strong>
            </article>
            <article class="stat">
                <span class="muted">Current Products</span>
                <strong>{{ $summary['current_products'] }}</strong>
            </article>
            <article class="stat">
                <span class="muted">Orders</span>
                <strong>{{ $summary['orders'] }}</strong>
            </article>
            <article class="stat">
                <span class="muted">Customers</span>
                <strong>{{ $summary['customers'] }}</strong>
            </article>
        </section>

        <section class="grid full-width-sections">
            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Application Tab</p>
                        <h2>{{ $formProduct ? 'Edit Product' : 'Add Product' }}</h2>
                    </div>
                    @if ($formProduct)
                        <a href="{{ route('northwind.index', ['tab' => 'application']) }}" class="soft-link">Switch to add mode</a>
                    @endif
                </div>

                <form method="POST" action="{{ $formProduct ? route('northwind.products.update', $formProduct) : route('northwind.products.store') }}">
                    @csrf
                    @if ($formProduct)
                        @method('PUT')
                    @endif

                    <div class="filters filters-wide">
                        <label>
                            Product name
                            <input type="text" name="product_name" value="{{ old('product_name', $formProduct?->product_name) }}" required>
                        </label>
                        <label>
                            Category
                            <select name="category_id">
                                <option value="">No category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $formProduct?->category_id) === (string) $category->id)>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Supplier
                            <select name="supplier_id">
                                <option value="">No supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $formProduct?->supplier_id) === (string) $supplier->id)>
                                        {{ $supplier->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Quantity per unit
                            <input type="text" name="quantity_per_unit" value="{{ old('quantity_per_unit', $formProduct?->quantity_per_unit) }}">
                        </label>
                        <label>
                            Unit price
                            <input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', $formProduct?->unit_price ?? '0.00') }}" required>
                        </label>
                        <label>
                            Units in stock
                            <input type="number" min="0" name="units_in_stock" value="{{ old('units_in_stock', $formProduct?->units_in_stock ?? 0) }}" required>
                        </label>
                        <label>
                            Units on order
                            <input type="number" min="0" name="units_on_order" value="{{ old('units_on_order', $formProduct?->units_on_order ?? 0) }}" required>
                        </label>
                        <label>
                            Reorder level
                            <input type="number" min="0" name="reorder_level" value="{{ old('reorder_level', $formProduct?->reorder_level ?? 0) }}" required>
                        </label>
                        <label class="checkbox-field">
                            <span>Product status</span>
                            <span class="checkbox-row">
                                <input type="hidden" name="discontinued" value="0">
                                <input type="checkbox" name="discontinued" value="1" @checked((bool) old('discontinued', $formProduct?->discontinued))>
                                Mark as discontinued
                            </span>
                        </label>
                    </div>

                    <div class="action-row">
                        <button type="submit">{{ $formProduct ? 'Save changes' : 'Add product' }}</button>
                        <span class="muted">Validation plus explicit fields keep the CRUD flow safer than blind mass updates.</span>
                    </div>
                </form>
            </article>

            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Application Tab</p>
                        <h2>Manage Products</h2>
                    </div>
                </div>

                <form method="GET" action="{{ route('northwind.index') }}">
                    <input type="hidden" name="tab" value="application">
                    <div class="filters">
                        <label>
                            Search products
                            <input type="text" name="product_search" value="{{ request('product_search') }}" placeholder="Chai">
                        </label>
                        <label>
                            Category
                            <select name="category_id">
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Include discontinued
                            <select name="include_discontinued">
                                <option value="0" @selected(request('include_discontinued', '0') === '0')>No</option>
                                <option value="1" @selected(request('include_discontinued') === '1')>Yes</option>
                            </select>
                        </label>
                    </div>
                    <button type="submit">Refresh table</button>
                </form>

                <table>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <a href="{{ route('northwind.products.show', $product) }}">{{ $product->product_name }}</a>
                                <div class="muted">{{ $product->quantity_per_unit ?? 'No package data' }}</div>
                            </td>
                            <td>{{ $product->category?->category_name ?? 'Unassigned' }}</td>
                            <td>{{ $product->supplier?->company_name ?? 'Unassigned' }}</td>
                            <td>${{ number_format((float) $product->unit_price, 2) }}</td>
                            <td>
                                <div class="inline-actions">
                                    <a href="{{ route('northwind.index', ['tab' => 'application', 'edit_product' => $product->id]) }}" class="soft-link">Edit</a>
                                    <form method="POST" action="{{ route('northwind.products.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger-button">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">No products matched the current filters.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="pagination">{{ $products->links() }}</div>
            </article>
        </section>

        <section class="grid full-width-sections">
            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Application Tab</p>
                        <h2>Recent Orders</h2>
                    </div>
                </div>
                <div class="stack">
                    @foreach ($orders as $order)
                        <div class="list-card">
                            <a href="{{ route('northwind.orders.show', $order) }}">Order #{{ $order->id }}</a>
                            <div class="muted">
                                {{ $order->customer?->company_name ?? 'Unknown customer' }} |
                                {{ optional($order->order_date)->format('M d, Y') ?? 'No order date' }} |
                                {{ $order->shipper?->company_name ?? 'No shipper' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Application Tab</p>
                        <h2>Customer Quick View</h2>
                    </div>
                </div>
                @foreach ($customers as $customer)
                    <div class="list-card">
                        <a href="{{ route('northwind.customers.show', $customer) }}">{{ $customer->company_name }}</a>
                        <div class="muted">{{ $customer->country ?? 'Unknown country' }} | {{ $customer->orders_count }} orders</div>
                    </div>
                @endforeach
            </article>
        </section>
    @endif

    @if ($activeTab === 'database')
        <section class="grid database-grid">
            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Database Tab</p>
                        <h2>Northwind Structure</h2>
                    </div>
                </div>
                <div class="table-list">
                    @foreach ($databaseTables as $table)
                        <a href="{{ route('northwind.index', ['tab' => 'database', 'db_table' => $table['name']]) }}" class="table-card {{ $selectedTable === $table['name'] ? 'is-selected' : '' }}">
                            <strong>{{ $table['name'] }}</strong>
                            <span>{{ $table['columns'] }} columns</span>
                            <span>{{ $table['rows'] }} rows</span>
                        </a>
                    @endforeach
                </div>
            </article>

            <div class="stack">
                <article class="panel">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Schema View</p>
                            <h2>{{ $selectedTable }}</h2>
                        </div>
                    </div>
                    <table>
                        <thead>
                        <tr>
                            <th>Column</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Key</th>
                            <th>Default</th>
                            <th>Extra</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($selectedTableColumns as $column)
                            <tr>
                                <td>{{ $column['name'] }}</td>
                                <td>{{ $column['type'] }}</td>
                                <td>{{ $column['null'] }}</td>
                                <td>{{ $column['key'] ?: '-' }}</td>
                                <td>{{ $column['default'] ?? 'NULL' }}</td>
                                <td>{{ $column['extra'] ?: '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </article>

                <article class="panel">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Data Preview</p>
                            <h2>{{ $selectedTable }} Sample Rows</h2>
                        </div>
                    </div>
                    @if (count($selectedTableRows))
                        <table>
                            <thead>
                            <tr>
                                @foreach (array_keys($selectedTableRows[0]) as $header)
                                    <th>{{ $header }}</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($selectedTableRows as $row)
                                <tr>
                                    @foreach ($row as $value)
                                        <td>{{ is_bool($value) ? ($value ? '1' : '0') : ($value ?? 'NULL') }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="muted">This table currently has no rows to preview.</p>
                    @endif
                </article>

                <article class="panel">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Database Objects</p>
                            <h2>Views and Procedures</h2>
                        </div>
                    </div>
                    @foreach ($databaseObjects as $object)
                        <div class="list-card">
                            <strong>{{ $object['name'] }}</strong>
                            <div class="muted">{{ $object['type'] }} | {{ $object['purpose'] }}</div>
                        </div>
                    @endforeach
                </article>
            </div>
        </section>
    @endif

    @if ($activeTab === 'cmd')
        <section class="grid two-up">
            <article class="panel terminal-panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">CMD Tab</p>
                        <h2>SQL Terminal</h2>
                    </div>
                </div>
                <form method="POST" action="{{ route('northwind.sql-console') }}">
                    @csrf
                    <label>
                        SQL command
                        <textarea name="sql" rows="9" class="terminal-input" placeholder="SELECT * FROM products LIMIT 5;">{{ old('sql', $sqlConsole['sql'] ?? 'SELECT * FROM products LIMIT 5;') }}</textarea>
                    </label>
                    <div class="action-row">
                        <button type="submit">Run query</button>
                        <span class="muted">Supported: SELECT, SHOW, DESCRIBE, DESC, EXPLAIN</span>
                    </div>
                </form>
            </article>

            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">CMD Output</p>
                        <h2>Results</h2>
                    </div>
                </div>

                @if (! empty($sqlConsole['error']))
                    <div class="terminal-output terminal-error">{{ $sqlConsole['error'] }}</div>
                @elseif (! empty($sqlRows))
                    <p class="muted">{{ $sqlConsole['count'] ?? count($sqlRows) }} row(s) returned.</p>
                    <table>
                        <thead>
                        <tr>
                            @foreach ($sqlHeaders as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($sqlRows as $row)
                            <tr>
                                @foreach ($sqlHeaders as $header)
                                    <td>{{ $row[$header] ?? 'NULL' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="terminal-output">
                        Ready for a read-only query. Example: <code>SELECT product_name, unit_price FROM products ORDER BY unit_price DESC LIMIT 5</code>
                    </div>
                @endif
            </article>
        </section>
    @endif

    @if ($activeTab === 'guideline')
        <section class="grid two-up">
            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Guideline Tab</p>
                        <h2>Northwind Database Tutorial</h2>
                    </div>
                </div>
                <div class="stack prose-stack">
                    <div class="list-card">
                        <strong>1. Learn the relationships first</strong>
                        <p class="muted">Products belong to suppliers and categories. Orders connect customers, employees, shippers, and line items in <code>order_details</code>.</p>
                    </div>
                    <div class="list-card">
                        <strong>2. Start with read queries</strong>
                        <p class="muted">Use <code>SELECT</code>, joins, filters, grouping, and ordering before touching write operations. That makes the schema much easier to understand.</p>
                    </div>
                    <div class="list-card">
                        <strong>3. Use constraints as documentation</strong>
                        <p class="muted">Primary keys, foreign keys, nullable rules, and default values communicate what the data model expects.</p>
                    </div>
                    <div class="list-card">
                        <strong>4. Prefer migrations over manual drift</strong>
                        <p class="muted">Schema changes tracked in Laravel migrations are safer to review and reproduce than ad hoc production edits.</p>
                    </div>
                </div>
            </article>

            <article class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Guideline Tab</p>
                        <h2>Database Security Basics</h2>
                    </div>
                </div>
                <div class="stack prose-stack">
                    <div class="list-card">
                        <strong>Parameterized queries</strong>
                        <p class="muted">Never concatenate request input into SQL strings. Use the query builder, Eloquent, or bound parameters.</p>
                    </div>
                    <div class="list-card">
                        <strong>Least privilege</strong>
                        <p class="muted">The web app should not connect as a database superuser. Split read, write, migration, and admin privileges where possible.</p>
                    </div>
                    <div class="list-card">
                        <strong>Guard destructive tools</strong>
                        <p class="muted">Raw SQL consoles should be restricted, audited, and usually read-only in shared environments. Browser-exposed write consoles are high risk.</p>
                    </div>
                    <div class="list-card">
                        <strong>Validate and authorize CRUD actions</strong>
                        <p class="muted">Even internal admin pages need CSRF protection, field validation, and explicit authorization around who can create, edit, and delete records.</p>
                    </div>
                    <div class="list-card">
                        <strong>Backups and change review</strong>
                        <p class="muted">Before schema or bulk data changes, verify backups, review queries, and test on staging data first.</p>
                    </div>
                </div>
            </article>
        </section>
    @endif
@endsection
