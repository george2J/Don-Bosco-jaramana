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

        /*
        |--------------------------------------------------------------------------
        | ALL PERMISSIONS
        |--------------------------------------------------------------------------
        */

        $permissions = [
            //activity_log
            'view activity logs',

            // Applications
            'view applications',
            'change application status',

            // Interviews
            'view interviews',
            'create interviews',
            'update interviews',
            'evaluate interviews',

            // Interview Questions
            'view interview questions',
            'create interview questions',
            'update interview questions',
            'delete interview questions',

            // Interview Answers
            'view interview answers',
            'create interview answers',
            'update interview answers',
            'delete interview answers',

            // Admission Decisions
            'view admission decisions',
            'create admission decisions',
            'update admission decisions',
            'make final decision',

            // Courses
            'manage courses',

            // Users
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLES
        |--------------------------------------------------------------------------
        */

        $admin = Role::firstOrCreate([
            'name' => 'Admin',
        ]);

        $officer = Role::firstOrCreate([
            'name' => 'Admission Officer',
        ]);

        $interviewer = Role::firstOrCreate([
            'name' => 'Interviewer',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        $admin->syncPermissions(
            Permission::all()
        );

        /*
        |--------------------------------------------------------------------------
        | ADMISSION OFFICER
        |--------------------------------------------------------------------------
        */

        $officer->syncPermissions([
             //activity_log
            'view activity logs',

            // Applications
            'view applications',
            'change application status',

            // Interviews
            'view interviews',
            'create interviews',
            'update interviews',
            'evaluate interviews',

            // Interview Questions
            'view interview questions',
            'create interview questions',
            'update interview questions',
            'delete interview questions',

            // Interview Answers
            'view interview answers',
            'create interview answers',
            'update interview answers',
            'delete interview answers',

            // Admission Decisions
            'view admission decisions',
            'create admission decisions',
            'update admission decisions',

            // Courses
            'manage courses',

        ]);

        /*
        |--------------------------------------------------------------------------
        | INTERVIEWER
        |--------------------------------------------------------------------------
        */

        $interviewer->syncPermissions([

            // Interviews
            'view interviews',
            'update interviews',
            'create interviews',
            'evaluate interviews',

            // Interview Questions
            'view interview questions',
            'create interview questions',
            'update interview questions',
            'delete interview questions',

            // Interview Answers
            'view interview answers',
            'create interview answers',
            'update interview answers',
            'delete interview answers',
        ]);
    }
}
