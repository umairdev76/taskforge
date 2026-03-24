<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ClientTest extends TestCase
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
    public function test_cannot_delete_client_with_active_projects(): void
    {
        // ARRANGE
        $manager = User::factory()->create(['role' => 'manager']);
        $client = Client::factory()->create(['created_by' => $manager->id]);
        Project::factory()->create([
            'client_id'   => $client->id,
            'archived_at' => null, // active project
        ]);

        // ACT
        $response = $this->actingAs($manager)
            ->delete("/clients/{$client->id}");

        // ASSERT
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('clients', ['id' => $client->id]); // delete nahi hua
    }
}
