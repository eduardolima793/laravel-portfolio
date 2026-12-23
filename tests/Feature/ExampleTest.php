<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_entry_points(): void
    {
        $this->get('/')->assertRedirect('/en');
        $this->get('/en')->assertOk()->assertSee('Eduardo Lima');
        $this->get('/admin')->assertRedirect('/admin/login');
    }
}
