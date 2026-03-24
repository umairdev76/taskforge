<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProjectTest extends TestCase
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
    public function test_manager_can_create_project(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $client = Client::factory()->create(['created_by' => $manager->id]);

        // ACT
        $response = $this->actingAs($manager)->post('/projects', [
            'name'       => 'Test Project',
            'client_id'  => $client->id,
            'status'     => 'planning',
            'start_date' => '2026-01-01',
            'due_date'   => '2026-06-01',
        ]);

        // ASSERT
        $response->assertRedirect(); // redirect hua
        $this->assertDatabaseHas('projects', ['name' => 'Test Project']);
    }
    public function test_member_cannot_create_project(): void
    {
        // ARRANGE
        $member = User::factory()->create(['role' => 'member']);

        // ACT
        $response = $this->actingAs($member)->post('/projects', [
            'name' => 'Test Project',
        ]);

        // ASSERT
        $response->assertStatus(403);
    }
    public function test_cannot_archive_project_with_incomplete_tasks(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        Task::factory()->create([
            'project_id' => $project->id,
            'status'     => 'todo', // incomplete task
        ]);

        // ACT
        $response = $this->actingAs($manager)
            ->post("/projects/{$project->id}/archive");

        // ASSERT
        $response->assertRedirect();
        $response->assertSessionHas('error'); // error message aaya
        $this->assertNull($project->fresh()->archived_at); // archived nahi hua
    }
    public function test_can_archive_project_when_all_tasks_done(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        Task::factory()->create([
            'project_id' => $project->id,
            'status'     => 'done', // completed task
        ]);

        // ACT
        $this->actingAs($manager)->patch("/projects/{$project->id}/archive");

        // ASSERT
        $this->assertNotNull($project->fresh()->archived_at); // archived ho gaya
    }
}
