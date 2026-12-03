<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'admin' => 'Super Admin',
            'accountant' => 'Accountant',
            'teacher' => 'Teacher',
            'parent' => 'Parent',
            'student' => 'Student',
        ];

        foreach ($roles as $name => $label) {
            Role::query()->updateOrCreate(['name' => $name], ['label' => $label, 'is_system' => true]);
        }
    }
}
