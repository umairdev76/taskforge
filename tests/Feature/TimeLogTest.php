<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TimeLogTest extends TestCase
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
    public function test_time_log_minutes_max_600(): void
    {
        // ARRANGE
        $member = User::factory()->create(['role' => 'member']);
        $task = Task::factory()->create();

        // ACT
        $response = $this->actingAs($member)
            ->post("/tasks/{$task->id}/timelogs", [
                'minutes'   => 601, // max 600 hai
                'logged_at' => '2026-03-01',
            ]);

        // ASSERT
        $response->assertSessionHasErrors(['minutes']);
    }
    public function test_member_cannot_log_time_on_unassigned_project(): void
    {
        // ARRANGE
        $member = User::factory()->create(['role' => 'employee']);
        $task = Task::factory()->create(); // member assigned nahi hai

        // ACT
        $response = $this->actingAs($member)
            ->post("/tasks/{$task->id}/timelogs", [
                'minutes'   => 60,
                'logged_at' => '2026-03-01',
            ]);

        // ASSERT
        $response->assertStatus(403);
    }
}
