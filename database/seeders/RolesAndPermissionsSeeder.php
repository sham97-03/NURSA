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
            'manage_users',
            'manage_students',
            'manage_teachers',
            'manage_schedules',
            'manage_attendance',
            'manage_hospitals',
            'view_statistics',
            'manage_academic_structure',
            'manage_exams',
            'manage_exam_schedules',
            'manage_students',
            'manage_academic_structure',
            'manage_training',
            'manage_schedules',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        $adminRole = Role::firstOrCreate([
            'name' => 'admin'
        ]);

        $employeeRole = Role::firstOrCreate([
            'name' => 'employee'
        ]);

        $teacherRole = Role::firstOrCreate([
            'name' => 'teacher'
        ]);

        $studentRole = Role::firstOrCreate([
            'name' => 'student'
        ]);

        $supervisorRole = Role::firstOrCreate([
            'name' => 'supervisor'
        ]);

        $adminRole->givePermissionTo(
            Permission::all()
        );
}
}
