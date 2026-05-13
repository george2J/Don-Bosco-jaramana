<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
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

            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'Admin',
        ]);

        $officer = Role::firstOrCreate([
            'name' => 'Admission Officer',
        ]);

        $interviewer = Role::firstOrCreate([
            'name' => 'Interviewer',
        ]);

        $admin->givePermissionTo(Permission::all());



        $officer->givePermissionTo([

            'view applications',

            'change application status',

            'create interviews',

            'manage courses',

        ]);


        $interviewer->givePermissionTo([

            'view applications',

            'evaluate interviews',

        ]);
    }
}
