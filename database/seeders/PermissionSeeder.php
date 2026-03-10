<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $perms = [
            // Admin / structural
            'departments.view', 'departments.create', 'departments.update', 'departments.delete',
            'programs.view', 'programs.create', 'programs.update', 'programs.delete',
            'courses.view', 'courses.create', 'courses.update', 'courses.delete',
            'semesters.view', 'semesters.manage',

            // Offerings
            'course_offerings.view', 'course_offerings.manage',

            // Content
            'lessons.view', 'lessons.create', 'lessons.edit', 'lessons.delete',
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',

            // Grading
            'grading.grade', 'grading.view',

            // Enrollment
            'enrollment.view', 'enrollment.enroll', 'enrollment.drop', 'enrollment.manage',

            // Live classes
            'live_classes.view', 'live_classes.create', 'live_classes.edit', 'live_classes.delete',
            'live_classes.manage',

            // Dashboard / analytics
            'dashboard.admin', 'dashboard.student',

            // User management
            'users.view', 'users.create', 'users.update', 'users.delete',

            // Role / permission management
            'roles.view', 'roles.manage', 'permissions.manage',
        ];

        foreach ($perms as $p) {
            Permission::findOrCreate($p, 'web');
        }

        $superAdmin = Role::findOrCreate('superAdmin', 'web');
        $admin = Role::findOrCreate('admin', 'web');
        $professor = Role::findOrCreate('professor', 'web');
        $teachingStaff = Role::findOrCreate('teachingStaff', 'web');
        $staff = Role::findOrCreate('staff', 'web');
        $student = Role::findOrCreate('student', 'web');

        $allPermissions = Permission::query()->pluck('name')->values()->all();

        // Super admin gets everything
        $superAdmin->syncPermissions($allPermissions);

        // Admin gets all business permissions except role-permission matrix management
        $admin->syncPermissions(
            collect($allPermissions)
                ->reject(fn (string $permission): bool => in_array($permission, ['roles.view', 'roles.manage', 'permissions.manage'], true))
                ->values()
                ->all()
        );

        // Professor
        $professor->syncPermissions([
            'courses.view',
            'course_offerings.view',
            'lessons.view', 'lessons.create', 'lessons.edit', 'lessons.delete',
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',
            'grading.grade', 'grading.view',
            'enrollment.view',
            'live_classes.view', 'live_classes.create', 'live_classes.edit', 'live_classes.delete',
            'live_classes.manage',
        ]);

        // Teaching staff
        $teachingStaff->syncPermissions([
            'courses.view',
            'course_offerings.view',
            'lessons.view', 'lessons.create', 'lessons.edit', 'lessons.delete',
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',
            'grading.grade', 'grading.view',
            'enrollment.view',
            'live_classes.view', 'live_classes.create', 'live_classes.edit', 'live_classes.delete',
            'live_classes.manage',
        ]);

        // Staff
        $staff->syncPermissions([
            'courses.view',
            'course_offerings.view',
            'enrollment.view', 'enrollment.manage',
            'grading.view',
            'semesters.view',
        ]);

        // Student
        $student->syncPermissions([
            'courses.view',
            'course_offerings.view',
            'grading.view',
            'enrollment.enroll', 'enrollment.drop',
            'assignments.view',
            'exams.view',
            'dashboard.student',
        ]);
    }
}
