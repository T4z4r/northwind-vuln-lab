<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name', 15);
            $table->text('description')->nullable();
            $table->binary('picture')->nullable();
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 40);
            $table->string('contact_name', 30)->nullable();
            $table->string('contact_title', 30)->nullable();
            $table->string('address', 60)->nullable();
            $table->string('city', 15)->nullable();
            $table->string('region', 15)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 15)->nullable();
            $table->string('phone', 24)->nullable();
            $table->string('fax', 24)->nullable();
            $table->text('home_page')->nullable();
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->char('id', 5)->primary();
            $table->string('company_name', 40);
            $table->string('contact_name', 30)->nullable();
            $table->string('contact_title', 30)->nullable();
            $table->string('address', 60)->nullable();
            $table->string('city', 15)->nullable();
            $table->string('region', 15)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 15)->nullable();
            $table->string('phone', 24)->nullable();
            $table->string('fax', 24)->nullable();
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('last_name', 20);
            $table->string('first_name', 10);
            $table->string('title', 30)->nullable();
            $table->string('title_of_courtesy', 25)->nullable();
            $table->date('birth_date')->nullable();
            $table->date('hire_date')->nullable();
            $table->string('address', 60)->nullable();
            $table->string('city', 15)->nullable();
            $table->string('region', 15)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 15)->nullable();
            $table->string('home_phone', 24)->nullable();
            $table->string('extension', 4)->nullable();
            $table->binary('photo')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('reports_to')->nullable()->constrained('employees');
            $table->string('photo_path', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('shippers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 40);
            $table->string('phone', 24)->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 40);
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            $table->foreignId('category_id')->nullable()->constrained('categories');
            $table->string('quantity_per_unit', 20)->nullable();
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->smallInteger('units_in_stock')->default(0);
            $table->smallInteger('units_on_order')->default(0);
            $table->smallInteger('reorder_level')->default(0);
            $table->boolean('discontinued')->default(false);
            $table->timestamps();

            $table->index(['category_id', 'discontinued']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->char('customer_id', 5)->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreignId('employee_id')->nullable()->constrained('employees');
            $table->date('order_date')->nullable();
            $table->date('required_date')->nullable();
            $table->date('shipped_date')->nullable();
            $table->foreignId('ship_via')->nullable()->constrained('shippers');
            $table->decimal('freight', 10, 2)->default(0);
            $table->string('ship_name', 40)->nullable();
            $table->string('ship_address', 60)->nullable();
            $table->string('ship_city', 15)->nullable();
            $table->string('ship_region', 15)->nullable();
            $table->string('ship_postal_code', 10)->nullable();
            $table->string('ship_country', 15)->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'order_date']);
        });

        Schema::create('order_details', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->smallInteger('quantity')->default(1);
            $table->float('discount')->default(0);
            $table->timestamps();

            $table->primary(['order_id', 'product_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 64);
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('action', 20);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('source', 50)->default('database_trigger');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['table_name', 'record_id']);
            $table->index('action');
        });

        if (DB::getDriverName() === 'mysql') {
            // Keep the Northwind helper objects, but with portable names for app code.
            DB::unprepared('DROP VIEW IF EXISTS current_product_list');
            DB::unprepared('
                CREATE VIEW current_product_list AS
                SELECT id AS product_id, product_name
                FROM products
                WHERE discontinued = 0
            ');

            DB::unprepared('DROP PROCEDURE IF EXISTS ten_most_expensive_products');
            DB::unprepared('
                CREATE PROCEDURE ten_most_expensive_products()
                BEGIN
                    SELECT product_name, unit_price
                    FROM products
                    ORDER BY unit_price DESC
                    LIMIT 10;
                END
            ');

            DB::unprepared('DROP TRIGGER IF EXISTS products_after_insert_audit');
            DB::unprepared('DROP TRIGGER IF EXISTS products_after_update_audit');
            DB::unprepared('DROP TRIGGER IF EXISTS products_after_delete_audit');

            DB::unprepared('
                CREATE TRIGGER products_after_insert_audit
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
                END
            ');

            DB::unprepared('
                CREATE TRIGGER products_after_update_audit
                AFTER UPDATE ON products
                FOR EACH ROW
                BEGIN
                    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, source)
                    VALUES (
                        "products",
                        NEW.id,
                        "UPDATE",
                        JSON_OBJECT(
                            "product_name", OLD.product_name,
                            "supplier_id", OLD.supplier_id,
                            "category_id", OLD.category_id,
                            "unit_price", OLD.unit_price,
                            "units_in_stock", OLD.units_in_stock,
                            "discontinued", OLD.discontinued
                        ),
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
                END
            ');

            DB::unprepared('
                CREATE TRIGGER products_after_delete_audit
                AFTER DELETE ON products
                FOR EACH ROW
                BEGIN
                    INSERT INTO audit_logs (table_name, record_id, action, old_values, new_values, source)
                    VALUES (
                        "products",
                        OLD.id,
                        "DELETE",
                        JSON_OBJECT(
                            "product_name", OLD.product_name,
                            "supplier_id", OLD.supplier_id,
                            "category_id", OLD.category_id,
                            "unit_price", OLD.unit_price,
                            "units_in_stock", OLD.units_in_stock,
                            "discontinued", OLD.discontinued
                        ),
                        NULL,
                        "database_trigger"
                    );
                END
            ');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS products_after_insert_audit');
            DB::unprepared('DROP TRIGGER IF EXISTS products_after_update_audit');
            DB::unprepared('DROP TRIGGER IF EXISTS products_after_delete_audit');
            DB::unprepared('DROP VIEW IF EXISTS current_product_list');
            DB::unprepared('DROP PROCEDURE IF EXISTS ten_most_expensive_products');
        }

        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('shippers');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('categories');
    }
};
