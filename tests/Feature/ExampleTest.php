<?php

namespace Tests\Feature;

use Database\Seeders\NorthwindSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(NorthwindSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200)->assertSee('Northwind Control Center');
    }
}
