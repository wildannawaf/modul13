<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_root_route_redirects_to_the_employee_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/employees');
    }
}
