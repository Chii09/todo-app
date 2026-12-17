<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_title_is_required(): void
    {
        $response = $this->post('/tasks', ['title' => '']);
        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('tasks', 0);
    }
}
