<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'       => fake()->words(3, true),
            'client_id'  => Client::factory(),
            'status'     => 'planning',
            'start_date' => '2026-01-01',
            'due_date'   => '2026-12-01',
            'created_by' => User::factory()->manager(),
        ];
    }
}
