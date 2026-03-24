<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Managers
        User::create([
            'name'     => 'Manager One',
            'email'    => 'manager1@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'manager',
        ]);

        User::create([
            'name'     => 'Manager Two',
            'email'    => 'manager2@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'manager',
        ]);

        // Members
        User::create([
            'name'     => 'Member One',
            'email'    => 'member1@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'employee',
        ]);

        User::create([
            'name'     => 'Member Two',
            'email'    => 'member2@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'employee',
        ]);

        User::create([
            'name'     => 'Member Three',
            'email'    => 'member3@taskforge.com',
            'password' => bcrypt('password'),
            'role'     => 'employee',
        ]);
    }
}
