<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();
        $statuses = ['todo', 'in_progress', 'done'];

        for ($i = 1; $i <= 30; $i++) {
            Task::create([
                'project_id'  => $projects->random()->id,
                'title'       => 'Task ' . $i,
                'status'      => $statuses[array_rand($statuses)],
                'due_date'    => '2026-' . rand(1, 12) . '-' . rand(1, 28),
            ]);
        }

        // Kuch overdue tasks banao — job test ke liye
        Task::create([
            'project_id'  => $projects->first()->id,
            'title'       => 'Overdue Task',
            'status'      => 'todo',
            'due_date'    => '2026-01-01', // past date
        ]);
    }
}
