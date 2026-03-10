<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $perms = [
            // Admin / structural
            'departments.view', 'departments.create', 'departments.update', 'departments.delete',
            'programs.view', 'programs.create', 'programs.update', 'programs.delete',
            'courses.view', 'courses.create', 'courses.update', 'courses.delete',
            'semesters.view', 'semesters.manage',

            // Offerings
            'course_offerings.view', 'course_offerings.manage',

            // Content
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',

            // Grading
            'grading.grade', 'grading.view',

            // Enrollment
            'enrollment.view', 'enrollment.enroll', 'enrollment.drop', 'enrollment.manage',

            // Live classes
            'live_classes.manage',

            // Dashboard / analytics
            'dashboard.admin', 'dashboard.student',
        ];

        foreach ($perms as $p) {
            Permission::findOrCreate($p);
        }

        $superAdmin    = Role::findOrCreate('superAdmin');
        $admin         = Role::findOrCreate('admin');
        $professor     = Role::findOrCreate('professor');
        $teachingStaff = Role::findOrCreate('teachingStaff');
        $staff         = Role::findOrCreate('staff');
        $student       = Role::findOrCreate('student');

        // Super admin & admin get everything
        $superAdmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo(Permission::all());

        // Professor
        $professor->givePermissionTo([
            'courses.view',
            'course_offerings.view',
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',
            'grading.grade', 'grading.view',
            'enrollment.view',
            'live_classes.manage',
        ]);

        // Teaching staff
        $teachingStaff->givePermissionTo([
            'courses.view',
            'course_offerings.view',
            'lessons.manage',
            'assignments.view', 'assignments.manage',
            'exams.view', 'exams.manage',
            'grading.grade', 'grading.view',
            'enrollment.view',
            'live_classes.manage',
        ]);

        // Staff
        $staff->givePermissionTo([
            'courses.view',
            'course_offerings.view',
            'enrollment.view', 'enrollment.manage',
            'grading.view',
            'semesters.view',
        ]);

        // Student
        $student->givePermissionTo([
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
