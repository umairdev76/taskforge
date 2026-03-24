<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients  = Client::all();
        $managers = User::where('role', 'manager')->get();
        $members  = User::where('role', 'employee')->get();
        $statuses = ['planning', 'active', 'done','in_progress'];

        for ($i = 1; $i <= 10; $i++) {
            $project = Project::create([
                'name'       => 'Project ' . $i,
                'client_id'  => $clients->random()->id,
                'status'     => $statuses[array_rand($statuses)],
                'start_date' => '2026-01-01',
                'due_date'   => '2026-12-01',
                'created_by' => $managers->random()->id,
            ]);

            // Members assign karo
            $project->members()->attach($members->random(2)->pluck('id'));
        }
    }
}
