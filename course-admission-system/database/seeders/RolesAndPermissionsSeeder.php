<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();


        $permissions = [
            'view applications',
            'change application status',
            'create interviews',
            'evaluate interviews',
            'make final decision',
            'manage courses',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }



        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $officer = Role::firstOrCreate(['name' => 'Admission Officer']);
        $interviewer = Role::firstOrCreate(['name' => 'Interviewer']);

        // Admin = كل شي
        $admin->syncPermissions(Permission::all());

        // Admission Officer
        $officer->syncPermissions([
            'view applications',
            'change application status',
            'create interviews',
            'manage courses',
        ]);

        // Interviewer
        $interviewer->syncPermissions([
            'view applications',
            'evaluate interviews',
        ]);
    }
}
