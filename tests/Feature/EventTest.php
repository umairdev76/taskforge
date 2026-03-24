<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EventTest extends TestCase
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
    public function test_project_archived_event_fires_and_audit_log_is_created(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        // saare tasks done karo
        Task::factory()->create(['project_id' => $project->id, 'status' => 'done']);

        // ACT
        (new \App\Services\ProjectService())->archiveProject($project, $manager);

        // ASSERT
        $this->assertDatabaseHas('audit_logs', [
            'action'         => 'project_archived',
            'auditable_type' => Project::class,
            'auditable_id'   => $project->id,
        ]);
    }
}
