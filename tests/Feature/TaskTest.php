<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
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
    public function test_task_due_date_cannot_be_before_project_start(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $project = Project::factory()->create([
            'created_by' => $manager->id,
            'start_date' => '2026-03-01',
        ]);

        // ACT
        $response = $this->actingAs($manager)
            ->post("/projects/{$project->id}/tasks", [
                'title'    => 'Test Task',
                'status'   => 'todo',
                'due_date' => '2026-01-01', // start_date se pehle
            ]);

        // ASSERT
        $response->assertSessionHasErrors(['due_date']);
    }
}
