<?php

namespace Database\Seeders;

use App\Models\Unit;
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
        $adminUnit = Unit::first();

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@antech.local',
            'password' => bcrypt('password'),
            'role_unit_id' => $adminUnit?->id,
            'role_name' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'HR User',
            'email' => 'hr@antech.local',
            'password' => bcrypt('password'),
            'role_unit_id' => $adminUnit?->id,
            'role_name' => 'hr',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@antech.local',
            'password' => bcrypt('password'),
            'role_unit_id' => $adminUnit?->id,
            'role_name' => 'supervisor',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Unit Head User',
            'email' => 'unithead@antech.local',
            'password' => bcrypt('password'),
            'role_unit_id' => $adminUnit?->id,
            'role_name' => 'unit_head',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@antech.local',
            'password' => bcrypt('password'),
            'role_unit_id' => $adminUnit?->id,
            'role_name' => 'employee',
            'is_active' => true,
        ]);
    }
}

//UserSeeder creates 5 test users:
// - admin@antech.local (role: admin)
// - hr@antech.local (role: hr)
// - supervisor@antech.local (role: supervisor)
// - unithead@antech.local (role: unit_head)
// - employee@antech.local (role: employee)
///All password: password