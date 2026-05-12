<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NorthwindSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'category_name' => 'Beverages', 'description' => 'Soft drinks, coffees, teas, beers, and ales'],
            ['id' => 2, 'category_name' => 'Condiments', 'description' => 'Sweet and savory sauces, relishes, spreads, and seasonings'],
            ['id' => 3, 'category_name' => 'Confections', 'description' => 'Desserts, candies, and sweet breads'],
            ['id' => 4, 'category_name' => 'Dairy Products', 'description' => 'Cheeses'],
            ['id' => 5, 'category_name' => 'Grains/Cereals', 'description' => 'Breads, crackers, pasta, and cereal'],
            ['id' => 6, 'category_name' => 'Meat/Poultry', 'description' => 'Prepared meats'],
            ['id' => 7, 'category_name' => 'Produce', 'description' => 'Dried fruit and bean curd'],
            ['id' => 8, 'category_name' => 'Seafood', 'description' => 'Seaweed and fish'],
        ]);

        DB::table('suppliers')->insert([
            ['id' => 1, 'company_name' => 'Exotic Liquids', 'contact_name' => 'Charlotte Cooper', 'country' => 'UK'],
            ['id' => 2, 'company_name' => 'New Orleans Cajun Delights', 'contact_name' => 'Shelley Burke', 'country' => 'USA'],
            ['id' => 3, 'company_name' => 'Grandma Kelly\'s Homestead', 'contact_name' => 'Regina Murphy', 'country' => 'USA'],
            ['id' => 4, 'company_name' => 'Tokyo Traders', 'contact_name' => 'Yoshi Nagase', 'country' => 'Japan'],
        ]);

        DB::table('customers')->insert([
            ['id' => 'ALFKI', 'company_name' => 'Alfreds Futterkiste', 'contact_name' => 'Maria Anders', 'contact_title' => 'Sales Representative', 'city' => 'Berlin', 'country' => 'Germany', 'phone' => '030-0074321'],
            ['id' => 'ANATR', 'company_name' => 'Ana Trujillo Emparedados y helados', 'contact_name' => 'Ana Trujillo', 'contact_title' => 'Owner', 'city' => 'Mexico D.F.', 'country' => 'Mexico', 'phone' => '(5) 555-4729'],
            ['id' => 'BERGS', 'company_name' => 'Berglunds snabbkop', 'contact_name' => 'Christina Berglund', 'contact_title' => 'Order Administrator', 'city' => 'Lulea', 'country' => 'Sweden', 'phone' => '0921-12 34 65'],
            ['id' => 'BLAUS', 'company_name' => 'Blauer See Delikatessen', 'contact_name' => 'Hanna Moos', 'contact_title' => 'Sales Representative', 'city' => 'Mannheim', 'country' => 'Germany', 'phone' => '0621-08460'],
        ]);

        DB::table('employees')->insert([
            ['id' => 1, 'last_name' => 'Davolio', 'first_name' => 'Nancy', 'title' => 'Sales Representative', 'country' => 'USA', 'hire_date' => '2021-01-15', 'reports_to' => null],
            ['id' => 2, 'last_name' => 'Fuller', 'first_name' => 'Andrew', 'title' => 'Vice President, Sales', 'country' => 'USA', 'hire_date' => '2019-09-01', 'reports_to' => null],
            ['id' => 3, 'last_name' => 'Leverling', 'first_name' => 'Janet', 'title' => 'Sales Representative', 'country' => 'USA', 'hire_date' => '2022-03-11', 'reports_to' => 2],
        ]);

        DB::table('shippers')->insert([
            ['id' => 1, 'company_name' => 'Speedy Express', 'phone' => '(503) 555-9831'],
            ['id' => 2, 'company_name' => 'United Package', 'phone' => '(503) 555-3199'],
            ['id' => 3, 'company_name' => 'Federal Shipping', 'phone' => '(503) 555-9931'],
        ]);

        DB::table('products')->insert([
            ['id' => 1, 'product_name' => 'Chai', 'supplier_id' => 1, 'category_id' => 1, 'quantity_per_unit' => '10 boxes x 20 bags', 'unit_price' => 18.00, 'units_in_stock' => 39, 'discontinued' => false],
            ['id' => 2, 'product_name' => 'Chang', 'supplier_id' => 1, 'category_id' => 1, 'quantity_per_unit' => '24 - 12 oz bottles', 'unit_price' => 19.00, 'units_in_stock' => 17, 'discontinued' => false],
            ['id' => 3, 'product_name' => 'Aniseed Syrup', 'supplier_id' => 1, 'category_id' => 2, 'quantity_per_unit' => '12 - 550 ml bottles', 'unit_price' => 10.00, 'units_in_stock' => 13, 'discontinued' => false],
            ['id' => 4, 'product_name' => 'Chef Anton\'s Cajun Seasoning', 'supplier_id' => 2, 'category_id' => 2, 'quantity_per_unit' => '48 - 6 oz jars', 'unit_price' => 22.00, 'units_in_stock' => 53, 'discontinued' => false],
            ['id' => 5, 'product_name' => 'Chef Anton\'s Gumbo Mix', 'supplier_id' => 2, 'category_id' => 2, 'quantity_per_unit' => '36 boxes', 'unit_price' => 21.35, 'units_in_stock' => 0, 'discontinued' => true],
            ['id' => 6, 'product_name' => 'Grandma\'s Boysenberry Spread', 'supplier_id' => 3, 'category_id' => 2, 'quantity_per_unit' => '12 - 8 oz jars', 'unit_price' => 25.00, 'units_in_stock' => 120, 'discontinued' => false],
            ['id' => 7, 'product_name' => 'Ikura', 'supplier_id' => 4, 'category_id' => 8, 'quantity_per_unit' => '12 - 200 ml jars', 'unit_price' => 31.00, 'units_in_stock' => 20, 'discontinued' => false],
        ]);

        DB::table('orders')->insert([
            [
                'id' => 10248,
                'customer_id' => 'ALFKI',
                'employee_id' => 1,
                'order_date' => '2026-04-02',
                'required_date' => '2026-04-16',
                'shipped_date' => '2026-04-06',
                'ship_via' => 3,
                'freight' => 32.38,
                'ship_name' => 'Alfreds Futterkiste',
                'ship_address' => 'Obere Str. 57',
                'ship_city' => 'Berlin',
                'ship_postal_code' => '12209',
                'ship_country' => 'Germany',
            ],
            [
                'id' => 10249,
                'customer_id' => 'ANATR',
                'employee_id' => 2,
                'order_date' => '2026-04-08',
                'required_date' => '2026-04-22',
                'shipped_date' => '2026-04-10',
                'ship_via' => 1,
                'freight' => 11.61,
                'ship_name' => 'Ana Trujillo Emparedados y helados',
                'ship_address' => 'Avda. de la Constitucion 2222',
                'ship_city' => 'Mexico D.F.',
                'ship_postal_code' => '05021',
                'ship_country' => 'Mexico',
            ],
            [
                'id' => 10250,
                'customer_id' => 'BERGS',
                'employee_id' => 3,
                'order_date' => '2026-04-12',
                'required_date' => '2026-04-26',
                'shipped_date' => '2026-04-15',
                'ship_via' => 2,
                'freight' => 65.83,
                'ship_name' => 'Berglunds snabbkop',
                'ship_address' => 'Berguvsvagen 8',
                'ship_city' => 'Lulea',
                'ship_postal_code' => 'S-958 22',
                'ship_country' => 'Sweden',
            ],
        ]);

        DB::table('order_details')->insert([
            ['order_id' => 10248, 'product_id' => 1, 'unit_price' => 18.00, 'quantity' => 12, 'discount' => 0.00],
            ['order_id' => 10248, 'product_id' => 4, 'unit_price' => 22.00, 'quantity' => 10, 'discount' => 0.05],
            ['order_id' => 10249, 'product_id' => 2, 'unit_price' => 19.00, 'quantity' => 9, 'discount' => 0.00],
            ['order_id' => 10249, 'product_id' => 6, 'unit_price' => 25.00, 'quantity' => 40, 'discount' => 0.10],
            ['order_id' => 10250, 'product_id' => 3, 'unit_price' => 10.00, 'quantity' => 10, 'discount' => 0.00],
            ['order_id' => 10250, 'product_id' => 7, 'unit_price' => 31.00, 'quantity' => 15, 'discount' => 0.15],
        ]);
    }
}
