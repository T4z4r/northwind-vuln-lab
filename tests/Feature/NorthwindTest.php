<?php

namespace Tests\Feature;

use Database\Seeders\NorthwindSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NorthwindTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_seeded_data(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Northwind Control Center')
            ->assertSee('Chai')
            ->assertSee('Application')
            ->assertSee('Database');
    }

    public function test_products_api_supports_safe_search_filters(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->getJson('/api/products?search=Chef%20Anton')
            ->assertOk()
            ->assertJsonFragment([
                'product_name' => 'Chef Anton\'s Cajun Seasoning',
            ]);
    }

    public function test_application_tab_can_create_a_product(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->post('/products', [
            'product_name' => 'Lab Syrup',
            'supplier_id' => 1,
            'category_id' => 2,
            'quantity_per_unit' => '6 bottles',
            'unit_price' => 12.50,
            'units_in_stock' => 8,
            'units_on_order' => 0,
            'reorder_level' => 3,
            'discontinued' => 0,
        ])->assertRedirect('/?tab=application');

        $this->assertDatabaseHas('products', [
            'product_name' => 'Lab Syrup',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'table_name' => 'products',
            'action' => 'INSERT',
            'source' => 'database_trigger',
        ]);
    }

    public function test_sql_console_blocks_write_queries(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->from('/?tab=cmd')
            ->post('/sql-console', [
                'sql' => 'DELETE FROM products',
            ])
            ->assertRedirect('/?tab=cmd');

        $this->get('/?tab=cmd')
            ->assertSee('read-only');
    }

    public function test_cmd_tab_shows_playground_cards_and_audit_section(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->get('/?tab=cmd')
            ->assertOk()
            ->assertSee('Various Database Implementation Playgrounds')
            ->assertSee('Trigger Inspection Playground')
            ->assertSee('Recent Audit Trail')
            ->assertSee('Sample Trigger Implementation, Syntax, and Examples')
            ->assertSee('Generic MySQL Trigger Syntax');
    }

    public function test_guideline_tab_shows_step_by_step_sql_reference(): void
    {
        $this->seed(NorthwindSeeder::class);

        $this->get('/?tab=guideline')
            ->assertOk()
            ->assertSee('Step-by-Step Implementation Guide')
            ->assertSee('SQL Commands With Copy Option')
            ->assertSee('Create the audit table')
            ->assertSee('Create an insert audit trigger');
    }
}
