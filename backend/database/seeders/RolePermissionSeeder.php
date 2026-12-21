<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Job Seeker',
                'slug' => 'job-seeker',
                'description' => 'Search for jobs and manage applications.',
            ],
            [
                'name' => 'Recruiter',
                'slug' => 'recruiter',
                'description' => 'Manage company jobs and applicants.',
            ],
            [
                'name' => 'System Administrator',
                'slug' => 'system-admin',
                'description' => 'Manage platform configuration and access.',
            ],
        ];

        $permissions = [
            ['name' => 'View Jobs', 'slug' => 'jobs.view'],
            ['name' => 'Create Jobs', 'slug' => 'jobs.create'],
            ['name' => 'Update Jobs', 'slug' => 'jobs.update'],
            ['name' => 'Delete Jobs', 'slug' => 'jobs.delete'],
            ['name' => 'Apply for Jobs', 'slug' => 'applications.apply'],
            ['name' => 'View Applications', 'slug' => 'applications.view'],
            ['name' => 'Update Application Status', 'slug' => 'applications.update-status'],
            ['name' => 'Manage Company Profile', 'slug' => 'companies.manage'],
            ['name' => 'Approve Companies', 'slug' => 'companies.approve'],
            ['name' => 'Manage Users', 'slug' => 'users.manage'],
            ['name' => 'Manage Roles', 'slug' => 'roles.manage'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage'],
            ['name' => 'View Reports', 'slug' => 'reports.view'],
            ['name' => 'Manage Own Profile', 'slug' => 'profile.manage'],
            ['name' => 'Manage Job Categories', 'slug' => 'categories.manage', 'description' => 'Create, view, update, and delete job categories.'],
        ];

        foreach ($roles as $data) {
            Role::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        foreach ($permissions as $data) {
            Permission::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        $jobSeeker = Role::where('slug', 'job-seeker')->firstOrFail();
        $recruiter = Role::where('slug', 'recruiter')->firstOrFail();
        $admin = Role::where('slug', 'system-admin')->firstOrFail();

        $permissionIds = fn (array $slugs) => Permission::whereIn(
            'slug',
            $slugs
        )->pluck('id')->all();

        $jobSeeker->permissions()->syncWithoutDetaching(
            $permissionIds([
                'jobs.view',
                'applications.apply',
                'profile.manage',
            ])
        );

        $recruiter->permissions()->syncWithoutDetaching(
            $permissionIds([
                'jobs.view',
                'jobs.create',
                'jobs.update',
                'jobs.delete',
                'applications.view',
                'applications.update-status',
                'companies.manage',
                'profile.manage',
            ])
        );

        $admin->permissions()->syncWithoutDetaching(
            Permission::pluck('id')->all()
        );
    }
}
