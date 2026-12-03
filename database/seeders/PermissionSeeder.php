<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Permissions are additive across phases. Re-running this seeder after an
     * update only inserts the new rows and never removes custom role setups.
     */
    public function run(): void
    {
        $permissions = [
            'dashboard' => ['dashboard.view' => 'View dashboard'],
            'settings' => [
                'settings.view' => 'View settings',
                'settings.update' => 'Update settings',
            ],
            'users' => [
                'users.view' => 'View users',
                'users.create' => 'Create users',
                'users.update' => 'Update users',
                'users.delete' => 'Delete users',
            ],
            'system' => [
                'system.update' => 'Run system updates',
                'system.logs' => 'View activity logs',
            ],
        ];

        $names = [];
        foreach ($permissions as $module => $items) {
            foreach ($items as $name => $label) {
                Permission::query()->updateOrCreate(['name' => $name], ['module' => $module, 'label' => $label]);
                $names[] = $name;
            }
        }

        $admin = Role::query()->where('name', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching(
                Permission::query()->whereIn('name', $names)->pluck('id')->all()
            );
        }

        $teacher = Role::query()->where('name', 'teacher')->first();
        if ($teacher) {
            $teacher->permissions()->syncWithoutDetaching(
                Permission::query()->where('name', 'dashboard.view')->pluck('id')->all()
            );
        }

        $accountant = Role::query()->where('name', 'accountant')->first();
        if ($accountant) {
            $accountant->permissions()->syncWithoutDetaching(
                Permission::query()->where('name', 'dashboard.view')->pluck('id')->all()
            );
        }
    }
}
