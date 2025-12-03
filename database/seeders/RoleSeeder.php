<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator role with full access',
            ],
            [
                'name' => 'Marketing',
                'slug' => 'marketing',
                'description' => 'Marketing department role',
            ],
            [
                'name' => 'Operations',
                'slug' => 'operations',
                'description' => 'Operations department role',
            ],
            [
                'name' => 'HR',
                'slug' => 'hr',
                'description' => 'Human Resources department role',
            ],
            [
                'name' => 'Account',
                'slug' => 'account',
                'description' => 'Account department role',
            ],
            [
                'name' => 'Field Officer',
                'slug' => 'field-officer',
                'description' => 'Field Officer role',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
