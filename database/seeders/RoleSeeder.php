<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'sysadmin', 'description' => 'System Administrator with full access'],
            ['name' => 'librarian', 'description' => 'Librarian with management access'],
            ['name' => 'member', 'description' => 'Standard Library Member'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
