<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimeLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks   = Task::all();
        $members = User::where('role', 'employee')->get();

        for ($i = 1; $i <= 100; $i++) {
            TimeLog::create([
                'task_id'   => $tasks->random()->id,
                'user_id'   => $members->random()->id,
                'minutes'   => rand(15, 600),
                'logged_at' => '2026-0' . rand(1, 9) . '-' . rand(1, 28),
                'note'      => 'Work done on task ' . $i,
            ]);
        }
    }
}
