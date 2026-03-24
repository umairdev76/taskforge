<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managers = User::where('role', 'manager')->get();

        $clients = [
            'Ali Corp',
            'XYZ Ltd',
            'ABC Inc',
            'Tech Solutions',
            'Global Systems'
        ];

        foreach ($clients as $index => $name) {
            Client::create([
                'name'       => $name,
                'email'      => strtolower(str_replace(' ', '', $name)) . '@example.com',
                'created_by' => $managers[$index % 2]->id,
            ]);
        }
    }
}
