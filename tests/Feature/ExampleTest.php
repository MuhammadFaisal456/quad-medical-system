<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_dashboard(): void
    {
        $this->get('/')
            ->assertRedirect('/dashboard');
    }

    public function test_dashboard_page_loads(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome, John Doe')
            ->assertSee('My Credential Requests');
    }

    public function test_requests_index_page_loads(): void
    {
        $this->get('/requests')
            ->assertOk()
            ->assertSee('Manage Requests');
    }

    public function test_request_submission_page_loads(): void
    {
        $this->get('/requests/create')
            ->assertOk()
            ->assertSee('Submit Credential Request');
    }
}
