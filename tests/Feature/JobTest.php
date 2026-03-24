<?php

namespace Tests\Feature;

use App\Jobs\SendOverdueTaskNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class JobTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_overdue_task_job_is_queued(): void
    {
        // ARRANGE
        Queue::fake(); // actual queue nahi chalega

        // ACT
        dispatch(new SendOverdueTaskNotifications());

        // ASSERT
        Queue::assertPushed(SendOverdueTaskNotifications::class);
    }
}
