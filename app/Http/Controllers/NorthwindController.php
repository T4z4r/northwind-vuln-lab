<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class NorthwindController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'tab' => ['nullable', 'in:application,database,cmd,guideline'],
            'product_search' => ['nullable', 'string', 'max:60'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'include_discontinued' => ['nullable', 'boolean'],
            'db_table' => ['nullable', 'string', 'max:64'],
            'edit_product' => ['nullable', 'integer'],
        ]);

        $selectedTab = $filters['tab'] ?? 'application';
        $databaseTables = $this->northwindTables();
        $selectedTable = in_array($filters['db_table'] ?? 'products', $databaseTables, true)
            ? ($filters['db_table'] ?? 'products')
            : 'products';

        $products = Product::query()
            ->with(['category:id,category_name', 'supplier:id,company_name'])
            // Keep user input inside bound parameters; hand-built SQL strings are a common injection mistake.
            ->when($filters['product_search'] ?? null, fn ($query, $search) => $query->where('product_name', 'like', '%'.$search.'%'))
            ->when($filters['category_id'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when(! ($filters['include_discontinued'] ?? false), fn ($query) => $query->current())
            ->orderBy('product_name')
            ->paginate(10, ['*'], 'products_page')
            ->withQueryString();

        $orders = Order::query()
            ->with(['customer:id,company_name', 'employee:id,first_name,last_name', 'shipper:id,company_name'])
            ->latest('order_date')
            ->limit(6)
            ->get();

        $customers = Customer::query()
            ->withCount('orders')
            ->orderBy('company_name')
            ->limit(6)
            ->get();

        $editProduct = isset($filters['edit_product'])
            ? Product::find($filters['edit_product'])
            : null;

        return view('northwind.index', [
            'activeTab' => $selectedTab,
            'categories' => Category::orderBy('category_name')->get(['id', 'category_name']),
            'suppliers' => Supplier::orderBy('company_name')->get(['id', 'company_name']),
            'products' => $products,
            'orders' => $orders,
            'customers' => $customers,
            'editProduct' => $editProduct,
            'summary' => [
                'products' => Product::count(),
                'current_products' => Product::current()->count(),
                'orders' => Order::count(),
                'customers' => Customer::count(),
            ],
            'databaseTables' => $this->databaseTableSummaries($databaseTables),
            'selectedTable' => $selectedTable,
            'selectedTableColumns' => $this->describeTable($selectedTable),
            'selectedTableRows' => DB::table($selectedTable)->limit(6)->get()->map(fn ($row) => (array) $row)->all(),
            'databaseObjects' => $this->databaseObjects(),
            'databasePlaygrounds' => $this->databasePlaygrounds(),
            'recentAuditLogs' => DB::table('audit_logs')->latest('created_at')->limit(8)->get()->map(fn ($row) => (array) $row)->all(),
            'triggerReference' => $this->triggerReference(),
            'sqlConsole' => session('sql_console'),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        Product::create($validated);

        return redirect()
            ->route('northwind.index', ['tab' => 'application'])
            ->with('status', 'Product created successfully.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product->update($validated);

        return redirect()
            ->route('northwind.index', ['tab' => 'application'])
            ->with('status', 'Product updated successfully.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->orderDetails()->exists()) {
            return redirect()
                ->route('northwind.index', ['tab' => 'application'])
                ->with('error', 'This product is referenced by order details, so it cannot be deleted safely.');
        }

        $product->delete();

        return redirect()
            ->route('northwind.index', ['tab' => 'application'])
            ->with('status', 'Product deleted successfully.');
    }

    public function runSqlConsole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sql' => ['required', 'string', 'max:2000'],
        ]);

        $sql = trim($validated['sql']);
        $sql = preg_replace('/;+\s*$/', '', $sql) ?? $sql;

        if ($sql === '' || str_contains($sql, ';')) {
            return redirect()
                ->route('northwind.index', ['tab' => 'cmd'])
                ->withInput()
                ->with('sql_console', [
                    'sql' => $validated['sql'],
                    'error' => 'Run a single read-only statement at a time.',
                ]);
        }

        $firstToken = strtoupper((string) strtok($sql, " \n\t("));
        $allowed = ['SELECT', 'SHOW', 'DESCRIBE', 'DESC', 'EXPLAIN'];

        if (! in_array($firstToken, $allowed, true) || preg_match('/\b(INSERT|UPDATE|DELETE|DROP|ALTER|TRUNCATE|CREATE|REPLACE|GRANT|REVOKE|CALL)\b/i', $sql)) {
            return redirect()
                ->route('northwind.index', ['tab' => 'cmd'])
                ->withInput()
                ->with('sql_console', [
                    'sql' => $validated['sql'],
                    'error' => 'The console is intentionally read-only. Use SELECT, SHOW, DESCRIBE, DESC, or EXPLAIN only.',
                ]);
        }

        try {
            $rows = collect(DB::select($sql))->map(fn ($row) => (array) $row)->all();

            return redirect()
                ->route('northwind.index', ['tab' => 'cmd'])
                ->with('sql_console', [
                    'sql' => $validated['sql'],
                    'headers' => array_keys($rows[0] ?? []),
                    'rows' => $rows,
                    'count' => count($rows),
                ]);
        } catch (Throwable $exception) {
            return redirect()
                ->route('northwind.index', ['tab' => 'cmd'])
                ->withInput()
                ->with('sql_console', [
                    'sql' => $validated['sql'],
                    'error' => $exception->getMessage(),
                ]);
        }
    }

    public function showProduct(Product $product): View
    {
        $product->load([
            'category:id,category_name',
            'supplier:id,company_name,contact_name,country',
            'orderDetails.order.customer:id,company_name',
        ]);

        return view('northwind.product', compact('product'));
    }

    public function showOrder(Order $order): View
    {
        $order->load([
            'customer:id,company_name,contact_name,country',
            'employee:id,first_name,last_name,title',
            'shipper:id,company_name,phone',
            'details.product:id,product_name',
        ]);

        return view('northwind.order', compact('order'));
    }

    public function showCustomer(Customer $customer): View
    {
        $customer->load([
            'orders' => fn ($query) => $query
                ->with(['employee:id,first_name,last_name', 'shipper:id,company_name'])
                ->latest('order_date'),
        ]);

        return view('northwind.customer', compact('customer'));
    }

    protected function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:40'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'quantity_per_unit' => ['nullable', 'string', 'max:20'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'units_in_stock' => ['required', 'integer', 'min:0'],
            'units_on_order' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'discontinued' => ['nullable', 'boolean'],
        ]);

        $validated['discontinued'] = (bool) ($validated['discontinued'] ?? false);

        return $validated;
    }

    protected function northwindTables(): array
    {
        return [
            'categories',
            'suppliers',
            'customers',
            'employees',
            'shippers',
            'products',
            'orders',
            'order_details',
            'audit_logs',
        ];
    }

    protected function databaseTableSummaries(array $tables): array
    {
        return collect($tables)->map(function (string $table) {
            return [
                'name' => $table,
                'columns' => count(Schema::getColumnListing($table)),
                'rows' => DB::table($table)->count(),
            ];
        })->all();
    }

    protected function describeTable(string $table): array
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            return collect(DB::select("SHOW FULL COLUMNS FROM `{$table}`"))->map(fn ($column) => [
                'name' => $column->Field,
                'type' => $column->Type,
                'null' => $column->Null,
                'key' => $column->Key,
                'default' => $column->Default,
                'extra' => $column->Extra,
            ])->all();
        }

        return collect(DB::select("PRAGMA table_info(\"{$table}\")"))->map(fn ($column) => [
            'name' => $column->name,
            'type' => $column->type,
            'null' => $column->notnull ? 'NO' : 'YES',
            'key' => $column->pk ? 'PRI' : '',
            'default' => $column->dflt_value,
            'extra' => '',
        ])->all();
    }

    protected function databaseObjects(): array
    {
        $objects = [
            [
                'name' => 'audit_logs',
                'type' => 'AUDIT TABLE',
                'purpose' => 'Stores trigger-written change history for product inserts, updates, and deletes.',
            ],
            [
                'name' => 'current_product_list',
                'type' => 'VIEW',
                'purpose' => 'Lists active products only.',
            ],
        ];

        if (DB::getDriverName() === 'mysql') {
            $objects[] = [
                'name' => 'ten_most_expensive_products()',
                'type' => 'PROCEDURE',
                'purpose' => 'Returns the most expensive products first.',
            ];
            $objects[] = [
                'name' => 'products_after_insert_audit',
                'type' => 'TRIGGER',
                'purpose' => 'Writes an audit row after a product insert.',
            ];
            $objects[] = [
                'name' => 'products_after_update_audit',
                'type' => 'TRIGGER',
                'purpose' => 'Writes an audit row after a product update.',
            ];
            $objects[] = [
                'name' => 'products_after_delete_audit',
                'type' => 'TRIGGER',
                'purpose' => 'Writes an audit row after a product delete.',
            ];
        }

        return $objects;
    }

    protected function databasePlaygrounds(): array
    {
        return [
            [
                'title' => 'Relationship Join Playground',
                'category' => 'Joins',
                'description' => 'See how products relate to categories and suppliers in one query.',
                'sql' => 'SELECT p.product_name, c.category_name, s.company_name AS supplier_name
FROM products p
LEFT JOIN categories c ON c.id = p.category_id
LEFT JOIN suppliers s ON s.id = p.supplier_id
ORDER BY p.product_name
LIMIT 10',
            ],
            [
                'title' => 'Order Analytics Playground',
                'category' => 'Aggregates',
                'description' => 'Explore grouped reporting with totals and counts per customer.',
                'sql' => 'SELECT o.customer_id, COUNT(*) AS total_orders, ROUND(SUM(o.freight), 2) AS total_freight
FROM orders o
GROUP BY o.customer_id
ORDER BY total_orders DESC, total_freight DESC',
            ],
            [
                'title' => 'Inventory Health Playground',
                'category' => 'Operations',
                'description' => 'Find products that may need replenishment based on stock and reorder levels.',
                'sql' => 'SELECT product_name, units_in_stock, units_on_order, reorder_level
FROM products
WHERE discontinued = 0
ORDER BY units_in_stock ASC, reorder_level DESC',
            ],
            [
                'title' => 'View Inspection Playground',
                'category' => 'Views',
                'description' => 'Use the helper view to inspect active products only.',
                'sql' => 'SELECT * FROM current_product_list ORDER BY product_name LIMIT 10',
            ],
            [
                'title' => 'Line Item Drilldown Playground',
                'category' => 'Transactions',
                'description' => 'Trace order headers to their detail rows and linked products.',
                'sql' => 'SELECT o.id AS order_id, o.customer_id, p.product_name, od.quantity, od.unit_price, od.discount
FROM orders o
JOIN order_details od ON od.order_id = o.id
JOIN products p ON p.id = od.product_id
ORDER BY o.id DESC, p.product_name ASC
LIMIT 12',
            ],
            [
                'title' => 'Schema Explorer Playground',
                'category' => 'Schema',
                'description' => 'Inspect the products table structure directly from SQL.',
                'sql' => 'SHOW FULL COLUMNS FROM products',
            ],
            [
                'title' => 'Execution Plan Playground',
                'category' => 'Performance',
                'description' => 'Preview how the database plans a filtered read query.',
                'sql' => 'EXPLAIN SELECT * FROM order_details WHERE order_id = 10248',
            ],
            [
                'title' => 'Audit Trail Playground',
                'category' => 'Audits',
                'description' => 'Inspect the most recent audit records written by the database.',
                'sql' => 'SELECT id, table_name, record_id, action, source, created_at
FROM audit_logs
ORDER BY created_at DESC, id DESC
LIMIT 20',
            ],
            [
                'title' => 'Trigger Inspection Playground',
                'category' => 'Triggers',
                'description' => 'Review installed database triggers that support auditing.',
                'sql' => 'SHOW TRIGGERS',
            ],
            [
                'title' => 'Customer Activity Playground',
                'category' => 'Business Logic',
                'description' => 'Review customers alongside their order activity and countries.',
                'sql' => 'SELECT c.id, c.company_name, c.country, COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON o.customer_id = c.id
GROUP BY c.id, c.company_name, c.country
ORDER BY order_count DESC, c.company_name ASC',
            ],
        ];
    }

    protected function triggerReference(): array
    {
        return [
            'syntax' => [
                'title' => 'Generic MySQL Trigger Syntax',
                'sql' => 'CREATE TRIGGER trigger_name
AFTER INSERT ON table_name
FOR EACH ROW
BEGIN
    -- trigger body
END',
            ],
            'implementation' => [
                'title' => 'Current Audit Trigger Pattern',
                'sql' => 'CREATE TRIGGER products_after_insert_audit
AFTER INSERT ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, source)
    VALUES (
        "products",
        NEW.id,
        "INSERT",
        NULL,
        JSON_OBJECT(
            "product_name", NEW.product_name,
            "supplier_id", NEW.supplier_id,
            "category_id", NEW.category_id,
            "unit_price", NEW.unit_price,
            "units_in_stock", NEW.units_in_stock,
            "discontinued", NEW.discontinued
        ),
        "database_trigger"
    );
END',
            ],
            'samples' => [
                [
                    'title' => 'Update Audit Trigger Sample',
                    'sql' => 'CREATE TRIGGER products_after_update_audit
AFTER UPDATE ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, source)
    VALUES (
        "products",
        NEW.id,
        "UPDATE",
        JSON_OBJECT("product_name", OLD.product_name, "unit_price", OLD.unit_price),
        JSON_OBJECT("product_name", NEW.product_name, "unit_price", NEW.unit_price),
        "database_trigger"
    );
END',
                ],
                [
                    'title' => 'Delete Audit Trigger Sample',
                    'sql' => 'CREATE TRIGGER products_after_delete_audit
AFTER DELETE ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, source)
    VALUES (
        "products",
        OLD.id,
        "DELETE",
        JSON_OBJECT("product_name", OLD.product_name, "unit_price", OLD.unit_price),
        NULL,
        "database_trigger"
    );
END',
                ],
                [
                    'title' => 'Inventory Rule Trigger Sample',
                    'sql' => 'CREATE TRIGGER products_before_insert_defaults
BEFORE INSERT ON products
FOR EACH ROW
BEGIN
    IF NEW.units_in_stock < 0 THEN
        SET NEW.units_in_stock = 0;
    END IF;
END',
                ],
            ],
        ];
    }
}
